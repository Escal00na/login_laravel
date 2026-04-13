@component('mail::message')
# ⚠️ Alerta de Stock Bajo

Hola,

El siguiente producto tiene un nivel de stock bajo:

---

### 🛒 Producto:
**{{ $producto->nombre }}**

### 📦 Stock actual:
**{{ $producto->stock }}**

---

@component('mail::button', ['url' => url('/productos/'.$producto->id)])
Ver producto
@endcomponent

---

Por favor, revisa el inventario lo antes posible.

Gracias,<br>
{{ config('app.name') }}
@endcomponent

    /**
     * Definimos la plantilla que usaremos.
     */
    public function content(): Content
    {
        return new Content(
            'emails.stock-bajo'
        );
    }
}