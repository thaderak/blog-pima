<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'phone',
    'city',
    'bio',
    'preferred_weave',
    'avatar_color',
    'newsletter_subscribed',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Curated editorial monogram palettes matching Peru Pima branding.
     *
     * @var array<string, array{label: string, swatch: string, classes: string}>
     */
    public const AVATAR_THEMES = [
        'charcoal' => [
            'label' => 'Carbón Pima',
            'swatch' => '#191612',
            'classes' => 'bg-pima-900 text-pima-50',
        ],
        'gold' => [
            'label' => 'Oro Satinado',
            'swatch' => '#C2A473',
            'classes' => 'bg-pima-gold text-pima-900',
        ],
        'terracotta' => [
            'label' => 'Terracota',
            'swatch' => '#B86B4D',
            'classes' => 'bg-pima-terracotta text-white',
        ],
        'sage' => [
            'label' => 'Salvia Botánica',
            'swatch' => '#6B7B6B',
            'classes' => 'bg-pima-sage text-white',
        ],
        'walnut' => [
            'label' => 'Nogal Editorial',
            'swatch' => '#4F4539',
            'classes' => 'bg-pima-700 text-pima-50',
        ],
    ];

    /**
     * Textile weave preferences tailored to Peru Pima collections.
     *
     * @var array<string, array{title: string, subtitle: string}>
     */
    public const WEAVE_PREFERENCES = [
        'saten' => [
            'title' => 'Satén 600 Hilos',
            'subtitle' => 'Caída fluida, brillo sutil y suavidad sedosa',
        ],
        'percal' => [
            'title' => 'Percal Mate',
            'subtitle' => 'Tejido fresco, transpirable y tacto crujiente',
        ],
        'ambos' => [
            'title' => 'Equilibrio Estacional',
            'subtitle' => 'Alterno según el clima y la estación del año',
        ],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'newsletter_subscribed' => 'boolean',
        ];
    }

    /**
     * Compute up to two uppercase initials from the user's full name.
     */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
        }

        return $initials !== '' ? $initials : 'PP';
    }

    /**
     * Resolve Tailwind CSS classes for the user's selected monogram palette.
     */
    public function getAvatarClassesAttribute(): string
    {
        $key = $this->avatar_color ?? 'charcoal';

        return self::AVATAR_THEMES[$key]['classes'] ?? self::AVATAR_THEMES['charcoal']['classes'];
    }

    /**
     * Resolve human-readable label for the user's preferred weave.
     */
    public function getPreferredWeaveLabelAttribute(): ?string
    {
        if (! $this->preferred_weave) {
            return null;
        }

        return self::WEAVE_PREFERENCES[$this->preferred_weave]['title'] ?? null;
    }
}
