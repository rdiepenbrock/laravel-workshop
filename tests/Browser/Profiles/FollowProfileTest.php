<?php

use App\Models\Profile;

it('can follow a profile', function () {
    $profile = Profile::factory()->create();

    $otherProfile = Profile::factory()->create();

    $this->actingAs($profile->user);

    visit(route('profiles.show', $otherProfile))
        ->click('@follow-button')
        ->assertSee('You are now following '.$otherProfile->handle);
});
