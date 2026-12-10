<?php
// fichier app/View/Components/Partials/Alert.php

namespace App\View\Components\Partials;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component {
    const TYPES = [
        'success' => [
            'container' => 'bg-green-500/10 border-green-500/30 text-green-200',
            'icon' => 'text-green-400',
            'title' => 'text-green-100',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
        ],
        'error' => [
            'container' => 'bg-red-500/10 border-red-500/30 text-red-200',
            'icon' => 'text-red-400',
            'title' => 'text-red-100',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
        ],
        'warning' => [
            'container' => 'bg-amber-500/10 border-amber-500/30 text-amber-200',
            'icon' => 'text-yellow-400',
            'title' => 'text-amber-100',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>'
        ],
        'info' => [
            'container' => 'bg-blue-500/10 border-blue-500/30 text-blue-200',
            'icon' => 'text-blue-400',
            'title' => 'text-blue-100',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
        ]
    ];

    /**
     * Create a new component instance.
     */
    public function __construct(private string $type = 'info', private string $title = '', private string $message = '', private bool $dismissible = false) {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string {
        return view('components.partials.alert', [
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
            'dismissible' => $this->dismissible,
            'containerClasses' => self::TYPES[$this->type]['container'] ?? self::TYPES['info']['container'],
            'iconClasses' => self::TYPES[$this->type]['icon'] ?? self::TYPES['info']['icon'],
            'titleClasses' => self::TYPES[$this->type]['title'] ?? self::TYPES['info']['title'],
            'svgPath' => self::TYPES[$this->type]['svg'] ?? self::TYPES['info']['svg'],
        ]);
    }
}
