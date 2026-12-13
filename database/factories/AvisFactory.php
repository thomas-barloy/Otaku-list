<?php

namespace Database\Factories;

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Avis>
 */
class AvisFactory extends Factory
{
    /** Titres et commentaires réalistes, classés par note. */
    private const AVIS = [
        1 => [['Très décevant', "Je n'ai pas du tout accroché : le rythme est lent et les personnages sont creux."]],
        2 => [['Bof', "Quelques bonnes idées, mais l'ensemble manque de cohérence. Je me suis ennuyé à plusieurs reprises."]],
        3 => [['Correct sans plus', "Une œuvre sympathique qui se laisse suivre, sans être inoubliable. Le dessin est soigné."]],
        4 => [['Très bonne surprise', "Une histoire prenante et des personnages attachants. Quelques longueurs, mais je recommande !"]],
        5 => [
            ['Un chef-d’œuvre', "Scénario maîtrisé, personnages profonds, mise en scène magistrale. Un incontournable."],
            ['Coup de cœur absolu', "Impossible de décrocher, chaque chapitre est meilleur que le précédent."],
        ],
    ];

    public function definition(): array
    {
        $note = fake()->numberBetween(1, 5);
        [$titre, $contenu] = fake()->randomElement(self::AVIS[$note]);

        return [
            'oeuvre_id' => Oeuvre::factory(),
            'user_id' => User::factory(),
            'titre' => $titre,
            'contenu' => $contenu,
            'note' => $note,
            'created_at' => fake()->dateTimeBetween('-1 year'),
        ];
    }
}
