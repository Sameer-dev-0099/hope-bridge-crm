<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\PipelineStage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PipelineBoardController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $stages = PipelineStage::query()
            ->orderBy('sort_order')
            ->with([
                'contacts' => fn ($q) => $q->with(['user', 'pipelineStage'])->latest(),
            ])
            ->get();

        return view('board.index', compact('stages'));
    }

    public function move(Request $request, Contact $contact): JsonResponse
    {
        $this->authorize('update', $contact);

        $validated = $request->validate([
            'pipeline_stage_id' => ['required', 'integer', 'exists:pipeline_stages,id'],
        ]);

        $stage = PipelineStage::findOrFail($validated['pipeline_stage_id']);

        if ((int) $contact->pipeline_stage_id === (int) $stage->id) {
            return response()->json([
                'ok' => true,
                'stage_id' => $stage->id,
                'stage_name' => $stage->name,
            ]);
        }

        $contact->update([
            'pipeline_stage_id' => $stage->id,
        ]);

        return response()->json([
            'ok' => true,
            'stage_id' => $stage->id,
            'stage_name' => $stage->name,
        ]);
    }
}