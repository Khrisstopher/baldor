
<?php

use App\Models\Exercise;
use App\Models\Topic;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

// Comprueba que los temas y sus ejercicios se comparten ordenados en las props de Inertia.
test('sidebar topics and exercises are shared in position order', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $topicAtPosition20 = Topic::factory()->create([
        'position' => 20,
    ]);

    $topicAtPosition10 = Topic::factory()->create([
        'position' => 10,
    ]);

    $exerciseAtPosition20 = Exercise::factory()
        ->for($topicAtPosition10)
        ->create([
            'position' => 20,
        ]);

    $exerciseAtPosition10 = Exercise::factory()
        ->for($topicAtPosition10)
        ->create([
            'position' => 10,
        ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard')

            // Los temas se comparten ordenados por posición.
            ->has('sidebarTopics', 2)
            ->where('sidebarTopics.0.id', $topicAtPosition10->id)
            ->where('sidebarTopics.1.id', $topicAtPosition20->id)

            // Los ejercicios también se comparten ordenados por posición.
            ->has('sidebarTopics.0.exercises', 2)
            ->where(
                'sidebarTopics.0.exercises.0.id',
                $exerciseAtPosition10->id
            )
            ->where(
                'sidebarTopics.0.exercises.1.id',
                $exerciseAtPosition20->id
            )

            // No se comparten campos innecesarios.
            ->missing('sidebarTopics.0.description')
            ->missing('sidebarTopics.0.exercises.0.statement')
        );
});
