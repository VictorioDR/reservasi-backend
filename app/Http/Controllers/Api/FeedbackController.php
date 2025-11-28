<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFeedbackRequest;
use App\Http\Requests\UpdateFeedbackRequest;
use App\Http\Resources\FeedbackResource;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * @OA\Tag(
 *     name="Feedback",
 *     description="Feedback management"
 * )
 */
class FeedbackController extends Controller
{


    /**
     * @OA\Get(
     *     path="/api/admin/feedbacks",
     *     tags={"Feedback"},
     *     summary="List all feedbacks",
     *     security={{"bearerAuth":{}}},
     *     @OA\Responses(response=200, description="Success")
     * )
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Feedback list retrieved successfully',
            'data' => FeedbackResource::collection(Feedback::latest()->get()),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/admin/feedbacks",
     *     tags={"Feedback"},
     *     summary="Create a feedback",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="type", type="string", example="suggestion"),
     *             @OA\Property(property="message", type="string", example="Tambahkan AC!"),
     *             @OA\Property(property="related_reservation_id", type="integer", example=5)
     *         )
     *     ),
     *     @OA\Responses(response=201, description="Created")
     * )
     */
    public function store(StoreFeedbackRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        $feedback = Feedback::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Feedback created successfully',
            'data' => new FeedbackResource($feedback),
        ], 201);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/feedbacks/{id}",
     *     tags={"Feedback"},
     *     summary="Update feedback status",
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Responses(response=200, description="Updated")
     * )
     */
    public function update(UpdateFeedbackRequest $request, Feedback $feedback): JsonResponse
    {
        $feedback->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Feedback updated successfully',
            'data' => new FeedbackResource($feedback),
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/feedbacks/{id}",
     *     tags={"Feedback"},
     *     summary="Delete feedback"
     * )
     */
    public function destroy(Feedback $feedback): JsonResponse
    {
        $feedback->delete();

        return response()->json([
            'status' => true,
            'message' => 'Feedback deleted successfully',
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/feedbacks/{id}",
     *     tags={"Feedback"},
     *     summary="Show feedback detail"
     * )
     */
    public function show(Feedback $feedback): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Feedback retrieved successfully',
            'data' => new FeedbackResource($feedback),
        ]);
    }
}
