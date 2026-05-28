<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('renders the Weko Scholink landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Weko Scholink')
        ->assertSee('School operations, connected')
        ->assertSee('Access portal');
});
