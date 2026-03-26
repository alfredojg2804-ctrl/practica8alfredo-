<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected FileService $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    /**
     * Lista principal de productos (12 por página)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(8)
            ->withQueryString();

        return view("products.index", compact("products", "search"));
    }

    /**
     * Formulario crear producto
     */
    public function create()
    {
        return view("products.form");
    }

    /**
     * Guardar / Actualizar producto
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                "name" => "required|string|max:40",
                "price" => "required|numeric|min:1|max:9999999",
                "description" => "required|string",
            ]);

            $id = $request->input("id");

            if ($id) {
                // ACTUALIZAR
                $product = Product::findOrFail($id);
                $oldImage = $product->image;

                $product->update($validated);

                if ($request->hasFile("image")) {
                    $upload = $this->fileService->upload(
                        $request->file("image"),
                        "products"
                    );

                    if ($upload["success"]) {
                        $product->image = $upload["path"];
                        $product->save();

                        if ($oldImage) {
                            $this->fileService->delete($oldImage);
                        }
                    }
                }

            } else {

                // CREAR
                $product = Product::create($validated);

                if ($request->hasFile("image")) {
                    $upload = $this->fileService->upload(
                        $request->file("image"),
                        "products"
                    );

                    if ($upload["success"]) {
                        $product->image = $upload["path"];
                        $product->save();
                    }
                }
            }

            return redirect()
                ->route("products.index")
                ->with("success", "Producto guardado correctamente.");

        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Editar producto
     */
    public function edit(Product $product)
    {
        return view("products.form", compact("product"));
    }

    /**
     * Eliminar producto
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            $this->fileService->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route("products.index")
            ->with("success", "Producto eliminado correctamente.");
    }

    /**
     * Página welcome con 8 productos por página y soporte para búsqueda
     */
    public function welcome(Request $request)
    {
        $search = $request->input('search');

        $products = Product::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(8)
            ->withQueryString();

        return view('welcome', compact('products', 'search'));
    }

    /**
     * DataTables AJAX method
     */
    public function dataTable(Request $request)
    {
        $request->validate([
            "draw" => "integer",
            "start" => "integer|min:0",
            "length" => "integer|min:1|max:100",
            "search.value" => "nullable|string|max:255",
        ]);

        $query = Product::query();

        $search = $request->input("search.value");
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where("name", "like", "%{$search}%")
                    ->orWhere("description", "like", "%{$search}%");
            });
        }

        $totalRecords = Product::count();
        $recordsFiltered = $query->count();

        // Ordenamiento
        $columns = ["id", "name", "description", "price", "id"]; // Mismo orden que en la vista
        $orderColumnIndex = $request->input("order.0.column", 0);
        $orderDir = $request->input("order.0.dir", "desc");
        $query->orderBy($columns[$orderColumnIndex] ?? "id", $orderDir);

        $start = $request->input("start", 0);
        $length = $request->input("length", 10);
        $products = $query->skip($start)->take($length)->get();

        $data = $products->map(function ($product) {
            $imageHtml = "";
            if ($product->image && Storage::disk("public")->exists($product->image)) {
                $imageHtml = '<img src="' . asset("storage/" . $product->image) . '" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">';
            } else {
                $imageHtml = '<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"><i class="bi bi-image text-muted"></i></div>';
            }

            return [
                "image" => $imageHtml,
                "name" => $product->name,
                "description" => $product->description,
                "price" => '$' . number_format($product->price, 2),
                "actions" => '
                    <button class="btn btn-primary btn-sm" onclick="execute(\'/products/' . $product->id . '/edit\')">
                        <i class="bi bi-pencil"></i> <span class="d-none d-sm-inline">Edit</span>
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="deleteRecord(\'/products/' . $product->id . '\')">
                        <i class="bi bi-trash"></i> <span class="d-none d-sm-inline">Delete</span>
                    </button>
                ',
            ];
        });

        return response()->json([
            "draw" => (int) $request->input("draw"),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data,
        ]);
    }
}
