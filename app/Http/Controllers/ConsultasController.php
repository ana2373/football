<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Player;
use App\Models\Game;
use App\Models\President;

class ConsultasController extends Controller
{
    public function consulta()
    {
        $equiposConPresidentes = Team::with('president')->get();

        $jugadoresConGoles = Player::with('goals')->get();

        $juegosConDetalleGoles = Game::with('goals.player')->get();

        $juegosCompleto = Game::with(['teams', 'goals.player'])->get();

        $presidentesTodo = President::with('team.players.goals.game')->get();

        // Retornamos todo en un JSON 
        return response()->json([
            'primero' => $equiposConPresidentes,
            'segundo' => $jugadoresConGoles,
            'tercero' => $juegosConDetalleGoles,
            'cuarto' => $juegosCompleto,
            'quinto' => $presidentesTodo,
        ]);
    }
}