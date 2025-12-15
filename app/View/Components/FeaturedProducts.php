<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Product;

class FeaturedProducts extends Component
{
    // Propiedad pública disponible en la vista del componente
    public $featured;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Carga los productos destacados; cámbialo según tu columna/logic
        $this->featured = Product::where('category_id', 1)->take(10)->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.featured-products');
    }
}
