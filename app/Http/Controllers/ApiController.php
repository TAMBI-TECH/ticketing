<?php



namespace App\Http\Controllers\Api\AthleteController;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use Illuminate\Http\Request;


class AthleteController extends Controller
{
    public function index()
    {
        $athletes = Athlete::all();
        return response()->json($athletes);
    }

    public function store(Request $request)
    {
        $athlete = Athlete::create($request->all());
        return response()->json($athlete, 201);
    }

    public function show($id)
    {
        $athlete = Athlete::find($id);
        if (!$athlete) {
            return response()->json(['message' => 'Athlete not found'], 404);
        }
        return response()->json($athlete);
    }

    public function update(Request $request, $id)
    {
        $athlete = Athlete::find($id);
        if (!$athlete) {
            return response()->json(['message' => 'Athlete not found'], 404);
        }
        $athlete->update($request->all());
        return response()->json($athlete);
    }

    public function destroy($id)
    {
        $athlete = Athlete::find($id);
        if (!$athlete) {
            return response()->json(['message' => 'Athlete not found'], 404);
        }
        $athlete->delete();
        return response()->json(['message' => 'Athlete deleted successfully']);
    }
}