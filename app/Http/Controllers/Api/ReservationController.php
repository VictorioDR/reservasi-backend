<?php

namespace App\Http\Controllers\Api;

use App\Events\ReservationCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;


/**
 * @OA\Tag(
 *     name="Reservations",
 *     description="Room reservation"
 * )
 */
class ReservationController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/reservations",
     *     tags={"Reservations"},
     *     summary="List reservations",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(response=200, description="List of reservations")
     * )
     */
    public function index(): JsonResponse
    {
        try {
            $reservations = Reservation::with(['user', 'room.building', 'logs', 'usageReport'])
                ->latest()->get();

            return response()->json([
                'status' => true,
                'message' => 'List of reservations retrieved successfully',
                'data' => ReservationResource::collection($reservations),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to retrieve reservations', $e);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/reservations",
     *     tags={"Reservations"},
     *     summary="Create reservation",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="room_id", type="integer", example=3),
     *             @OA\Property(property="start_at", type="string", example="2025-01-29 10:00"),
     *             @OA\Property(property="end_at", type="string", example="2025-01-29 12:00"),
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="notes", type="string")
     *         )
     *     ),
     *     @OA\Responses(response=201, description="Created")
     * )
     */
    public function store(StoreReservationRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $validated['user_id'] = Auth::id() ?? 1;
            $validated['status'] = 'pending';

            $reservation = Reservation::create($validated)->load(['room', 'user']);

            return response()->json([
                'status' => true,
                'message' => 'Reservation created successfully',
                'data' => new ReservationResource($reservation),
            ], 201);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to create reservation', $e);
        }
    }


    /**
     * @OA\Get(
     *     path="/api/reservations/{id}",
     *     tags={"Reservations"},
     *     summary="Get reservation detail",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(response=200, description="Reservation detail")
     * )
     */
    public function show(Reservation $reservation): JsonResponse
    {
        try {
            $reservation->load(['user', 'room', 'logs', 'usageReport']);

            return response()->json([
                'status' => true,
                'message' => 'Reservation detail retrieved successfully',
                'data' => new ReservationResource($reservation),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to get reservation detail', $e);
        }
    }


    /**
     * @OA\Put(
     *     path="/api/reservations/{id}",
     *     tags={"Reservations"},
     *     summary="Update reservation status or notes",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="approved"),
     *             @OA\Property(property="notes", type="string", example="Approved by admin")
     *         )
     *     ),
     *     @OA\Responses(response=200, description="Reservation updated")
     * )
     */
    public function update(UpdateReservationRequest $request, Reservation $reservation): JsonResponse
    {
        try {
            $validated = $request->validated();
            $reservation->update($validated);

            return response()->json([
                'status' => true,
                'message' => 'Reservation updated successfully',
                'data' => new ReservationResource($reservation),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to update reservation', $e);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/reservations/{id}",
     *     tags={"Reservations"},
     *     summary="Delete reservation",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(response=200, description="Reservation deleted")
     * )
     */
    public function destroy(Reservation $reservation): JsonResponse
    {
        try {
            $reservation->delete();

            return response()->json([
                'status' => true,
                'message' => 'Reservation deleted successfully',
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to delete reservation', $e);
        }
    }

    private function errorResponse(string $message, Exception $e): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => "{$message}: {$e->getMessage()}",
        ], 500);
    }
}
