<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationLogRequest;
use App\Http\Requests\UpdateReservationLogRequest;
use App\Http\Resources\ReservationLogResource;
use App\Models\ReservationLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * @OA\Tag(
 *     name="Reservation Logs",
 *     description="Endpoints for managing reservation logs"
 * )
 */
class ReservationLogController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/reservation-logs",
     *     tags={"Reservation Logs"},
     *     summary="Get all reservation logs",
     *     security={{"bearerAuth":{}}},
     *     @OA\Responses(
     *         response=200,
     *         description="List of all reservation logs"
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $logs = ReservationLog::with(['reservation', 'actor'])
            ->latest()
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'List reservation logs',
            'data'    => ReservationLogResource::collection($logs)
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/reservation-logs",
     *     tags={"Reservation Logs"},
     *     summary="Create a reservation log entry",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"reservation_id", "action"},
     *             @OA\Property(property="reservation_id", type="integer", example=1),
     *             @OA\Property(property="action", type="string", example="approved"),
     *             @OA\Property(property="notes", type="string", example="Approved automatically by system")
     *         )
     *     ),
     *     @OA\Responses(response=201, description="Log created successfully")
     * )
     */
    public function store(StoreReservationLogRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['actor_id'] = Auth::id();

        $log = ReservationLog::create($data)
            ->load(['reservation', 'actor']);

        return response()->json([
            'status'  => true,
            'message' => 'Log created',
            'data'    => new ReservationLogResource($log)
        ], 201);
    }

    /**
     * @OA\Put(
     *     path="/api/reservation-logs/{id}",
     *     tags={"Reservation Logs"},
     *     summary="Update a reservation log",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Reservation log ID"
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="action", type="string", example="cancelled"),
     *             @OA\Property(property="notes", type="string", example="Cancelled by user")
     *         )
     *     ),
     *     @OA\Responses(response=200, description="Reservation log updated successfully")
     * )
     */
    public function update(UpdateReservationLogRequest $request, ReservationLog $reservationLog): JsonResponse
    {
        $reservationLog->update($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Reservation log updated',
            'data'    => new ReservationLogResource($reservationLog->load(['reservation', 'actor']))
        ]);
    }


    /**
     * @OA\Delete(
     *     path="/api/reservation-logs/{id}",
     *     tags={"Reservation Logs"},
     *     summary="Delete a reservation log",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Reservation log ID"
     *     ),
     *     @OA\Responses(response=200, description="Reservation log deleted successfully")
     * )
     */
    public function destroy(ReservationLog $reservationLog): JsonResponse
    {
        $reservationLog->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Reservation log deleted successfully'
        ]);
    }
}
