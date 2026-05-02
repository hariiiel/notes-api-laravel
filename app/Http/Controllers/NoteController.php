<?php

namespace App\Http\Controllers;

use App\Note;
use Illuminate\Http\Request;

/**
 * Controlador del recurso Note.
 *
 * Expone las cinco operaciones REST estándar:
 *   GET    /api/notes        index
 *   POST   /api/notes        store
 *   GET    /api/notes/{id}   show
 *   PUT    /api/notes/{id}   update
 *   DELETE /api/notes/{id}   destroy
 *
 * Conforme al enunciado de la actividad, las notas pueden
 * ser editadas por cualquier usuario, por lo cual el recurso
 * NO está protegido por el middleware auth:api.
 */
class NoteController extends Controller
{
    /**
     * Listado completo de notas, ordenadas de la más reciente a la más antigua.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $notes = Note::orderBy('id', 'desc')->get();

        return response()->json($notes, 200);
    }

    /**
     * Crea una nueva nota.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:150',
            'author'         => 'required|string|max:150',
            'body'           => 'required|string',
            'classification' => 'required|in:personal,trabajo,escuela,familia,otros',
            'note_date'      => 'nullable|date',
        ]);

        $data['user_id'] = optional($request->user())->id;
        $note            = Note::create($data);

        return response()->json($note, 201);
    }

    /**
     * Muestra una nota específica.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $note = Note::find($id);

        if (!$note) {
            return response()->json([
                'message' => 'Nota no encontrada',
            ], 404);
        }

        return response()->json($note, 200);
    }

    /**
     * Actualiza una nota existente.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $note = Note::find($id);

        if (!$note) {
            return response()->json([
                'message' => 'Nota no encontrada',
            ], 404);
        }

        $data = $request->validate([
            'title'          => 'sometimes|required|string|max:150',
            'author'         => 'sometimes|required|string|max:150',
            'body'           => 'sometimes|required|string',
            'classification' => 'sometimes|required|in:personal,trabajo,escuela,familia,otros',
            'note_date'      => 'nullable|date',
        ]);

        $note->update($data);

        return response()->json($note, 200);
    }

    /**
     * Elimina una nota.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $note = Note::find($id);

        if (!$note) {
            return response()->json([
                'message' => 'Nota no encontrada',
            ], 404);
        }

        $note->delete();

        return response()->json([
            'message'    => 'Nota eliminada correctamente',
            'deleted_id' => (int) $id,
        ], 200);
    }
}
