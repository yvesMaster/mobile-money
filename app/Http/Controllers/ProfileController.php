<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }
        return view('profile.index');
    }
    
    public function changePin(Request $request)
    {
        Log::info('=== CHANGEMENT PIN ===');
        Log::info('Données reçues:', $request->all());

        if (!isset($_SESSION['user_id'])) {
            Log::error('Pas de session');
            return response()->json(['error' => 'Non authentifie'], 401);
        }

        try {
            $request->validate([
                'phone' => 'required',
                'old_pin' => 'required|string|size:4',
                'new_pin' => 'required|string|size:4|different:old_pin'
            ]);

            $user = User::where('phone', $request->phone)->first();
            
            if (!$user) {
                Log::error('Utilisateur non trouvé: ' . $request->phone);
                return response()->json(['error' => 'Utilisateur non trouvé'], 404);
            }
            
            if (!Hash::check($request->old_pin, $user->pin_code)) {
                Log::error('Ancien PIN incorrect pour: ' . $user->name);
                return response()->json(['error' => 'Ancien PIN incorrect'], 401);
            }
            
            $user->pin_code = Hash::make($request->new_pin);
            $user->save();
            
            Log::info('PIN changé pour: ' . $user->name);
            return response()->json(['success' => true, 'message' => 'PIN modifié avec succès']);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Erreur validation: ' . json_encode($e->errors()));
            return response()->json(['error' => 'Erreur de validation', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Erreur: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}