<?php

/** @var \Laravel\Lumen\Routing\Router $router */

// OPTIONS for CORS — must be OUTSIDE all groups
$router->options('{any:.*}', function() {
    return response('OK', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
});

$router->get('/', function () use ($router) {
    return response()->json([
        'message' => 'Cricket Live Score API is running! 🏏',
        'version' => '1.0.0'
    ]);
});
$router->group(['prefix' => 'api'], function () use ($router) {

    // Auth Routes (public)
    $router->post('auth/login', 'AuthController@login');
     $router->get('test-admin', function () {
        return \App\Models\Admin::all();
    });

    // Public Routes
    $router->get('matches', 'MatchController@getMatches');
    $router->get('matches/{id}', 'MatchController@getMatch');
    $router->get('scores/{matchId}', 'ScoreController@getScore');
    $router->get('balls/{matchId}', 'ScoreController@getBallByBall');

    // Scorecard (public)
    $router->get('matches/{matchId}/scorecard', 'PlayerController@getScorecard');
    $router->get('matches/{matchId}/players', 'PlayerController@getPlayers');

    // Protected Routes (admin only)
    $router->group(['middleware' => 'auth'], function () use ($router) {

        // Auth
        $router->post('auth/logout', 'AuthController@logout');
        $router->get('auth/me', 'AuthController@me');

        // Matches
        $router->post('matches', 'MatchController@createMatch');
        $router->put('matches/{id}/status', 'MatchController@updateStatus');
        $router->post('matches/{id}/switch-innings', 'MatchController@switchInnings');

        // Scores
        $router->put('scores/{matchId}', 'ScoreController@updateScore');

        // Players
        $router->post('matches/{matchId}/players', 'PlayerController@addPlayer');
        $router->post('matches/{matchId}/start-innings', 'PlayerController@startInnings');
        $router->post('matches/{matchId}/set-bowler', 'PlayerController@setBowler');
        $router->post('matches/{matchId}/set-batsman', 'PlayerController@setNewBatsman');
        $router->post('matches/{matchId}/swap-batsmen', 'PlayerController@swapBatsmen');
    });

});