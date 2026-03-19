<?php

namespace App\Services;

use App\Models\Payment;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\CapabilityProfile;
use RuntimeException;

class ReceiptPrinter
{
    public function printPayment(Payment $payment): void
    {
        $config = config('services.escpos');
        $width = (int) ($config['width'] ?? 58);
        $profileName = (string) ($config['profile'] ?? 'simple');
        $profile = CapabilityProfile::load($profileName);
        $connectorType = (string) ($config['connector'] ?? 'network');
        if ($connectorType === 'network') {
            $host = (string) ($config['host'] ?? '');
            $port = (int) ($config['port'] ?? 9100);
            if ($host === '') {
                throw new RuntimeException('ESC/POS host vacío');
            }
            $connector = new NetworkPrintConnector($host, $port);
        } elseif ($connectorType === 'windows') {
            $printer = (string) ($config['printer'] ?? '');
            if ($printer === '') {
                throw new RuntimeException('ESC/POS printer vacío');
            }
            $connector = new WindowsPrintConnector($printer);
        } elseif ($connectorType === 'file') {
            $file = (string) ($config['file'] ?? '');
            if ($file === '') {
                throw new RuntimeException('ESC/POS file vacío');
            }
            $connector = new FilePrintConnector($file);
        } else {
            throw new RuntimeException('ESC/POS conector inválido');
        }

        $printer = new Printer($connector, $profile);
        
        // Optimización para EC PM 80330 (80mm)
        // Usar doble golpe y énfasis para máxima oscuridad ("mucho color")
        $printer->setEmphasis(true);
        $printer->setDoubleStrike(true);

        $store = config('app.name', 'MOVEON STORE');
        $user = $payment->user;
        $customer = $user?->name ?? 'Cliente';
        $dt = $payment->updated_at ?? now();
        $currency = strtoupper((string) $payment->currency);
        $symbol = $currency === 'EUR' ? '€' : ($currency === 'GBP' ? '£' : '$');

        // Para 80mm usualmente son 48 caracteres
        $chars = $width === 80 ? 48 : 32;
        $sep = str_repeat('=', $chars); // Usar '=' para separadores más visibles y gruesos

        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(2, 2);
        $printer->text($store . "\n");
        $printer->setTextSize(1, 1);
        $printer->text($sep . "\n");
        
        $printer->setJustification(Printer::JUSTIFY_LEFT);
        $printer->text($this->line("CLIENTE: " . strtoupper($customer), $chars) . "\n");
        $printer->text($this->line("PEDIDO: #" . $payment->id, $chars) . "\n");
        $printer->text($this->line("FECHA: " . $dt->format('d/m/Y H:i'), $chars) . "\n");
        $printer->text($sep . "\n");
        
        // Ajuste de columnas para 80mm (48 chars): Producto(26), Cant(10), Precio(12)
        $colWidths = $width === 80 ? [26, 10, 12] : [16, 6, 10];
        $printer->text($this->columns(['PRODUCTO', 'CANT', 'PRECIO'], $colWidths, $chars) . "\n");
        $printer->text(str_repeat('-', $chars) . "\n");
        
        foreach ($payment->cart_snapshot ?? [] as $it) {
            $name = strtoupper((string) ($it['name'] ?? ''));
            $qty = (int) ($it['quantity'] ?? 1);
            $price = (float) ($it['price'] ?? 0);
            
            if (mb_strlen($name) > $colWidths[0]) {
                $printer->text($this->line($name, $chars) . "\n");
                $printer->text($this->columns(['', (string) $qty, $symbol . number_format($price, 2)], $colWidths, $chars) . "\n");
            } else {
                $printer->text($this->columns([$name, (string) $qty, $symbol . number_format($price, 2)], $colWidths, $chars) . "\n");
            }
        }
        $printer->text($sep . "\n");
        
        $totalText = $symbol . number_format((float) $payment->amount, 2);
        $printer->setTextSize(2, 1); // Ancho doble para el total
        $printer->text($this->columns(['TOTAL:', '', $totalText], [$width === 80 ? 12 : 8, 4, $width === 80 ? 12 : 10], $width === 80 ? 24 : 16) . "\n");
        $printer->setTextSize(1, 1);
        $printer->text($sep . "\n");
        
        $method = strtoupper(str_replace('_', ' ', (string) $payment->method));
        $printer->text($this->line("METODO: " . $method, $chars) . "\n");
        if ($payment->reference) {
            $ref = $payment->reference;
            $printer->text("REF: " . $this->line($ref, $chars - 5) . "\n");
        }
        
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("\n¡GRACIAS POR TU COMPRA!\n");
        
        $printer->setEmphasis(false);
        $printer->setDoubleStrike(false);
        
        $printer->feed(3); // Un poco más de espacio antes del corte para que no se pierda nada
        $printer->cut();
        $printer->close();
    }

    protected function line(string $text, int $width): string
    {
        if (mb_strlen($text) > $width) {
            return mb_substr($text, 0, $width);
        }
        return $text;
    }

    protected function columns(array $values, array $widths, int $max): string
    {
        $parts = [];
        foreach ($values as $i => $v) {
            $w = $widths[$i] ?? 0;
            $val = (string) $v;
            if (mb_strlen($val) > $w) {
                $val = mb_substr($val, 0, $w);
            }
            if ($i === array_key_last($values)) {
                $parts[] = str_pad($val, $w, ' ', STR_PAD_LEFT);
            } else {
                $parts[] = str_pad($val, $w, ' ', STR_PAD_RIGHT);
            }
        }
        $line = implode('', $parts);
        if (mb_strlen($line) > $max) {
            $line = mb_substr($line, 0, $max);
        }
        return $line;
    }
}
