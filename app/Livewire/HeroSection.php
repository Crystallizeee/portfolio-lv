<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class HeroSection extends Component
{
    public string $name = 'Benidictus Tri Wibowo';
    public ?string $email = null;
    public ?string $linkedin = null;
    public ?string $github = null;

    public array $titles = [
        'ICT Risk Professional',
        'ISO 27001 Practitioner',
        'Offensive Security Enthusiast',
        'Home Lab Builder',
        'Blue Team Defender',
    ];

    public function mount(): void
    {
        $owner = Cache::get('portfolio_owner') ?? User::getPortfolioOwner();

        if ($owner) {
            $this->name = $owner->name ?: $this->name;
            $this->email = $owner->email;
            $this->linkedin = $owner->linkedin;
            $this->github = $owner->github;
        }
    }

    public function render()
    {
        return view('livewire.hero-section');
    }
}
