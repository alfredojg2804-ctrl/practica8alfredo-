<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
        $products = Product::orderBy('id', 'desc')->paginate(8);

        return view("products.index", compact("products"));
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
}
