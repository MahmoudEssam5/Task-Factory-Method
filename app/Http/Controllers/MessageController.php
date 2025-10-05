<?php

namespace App\Http\Controllers;

use App\Factories\NotficationFactroy;
use App\Services\SmsChanel;
use Illuminate\Http\Request;
use InvalidArgumentException;

class MessageController extends Controller
{
    public function sendable(Request $request)
    {
        $notfyMethodType = $request->input('chanel' , 'email');
        $notfyMethodMessage = $request->input('message' , 'Send to Email');


        try{
            $chanel = NotficationFactroy::create($notfyMethodType, $notfyMethodMessage);
            if ($notfyMethodType || $notfyMethodMessage) {
                return response()->json([
                    'Chanel' => 'Order processed successfully via ' . $notfyMethodType,
                    'message' => $notfyMethodMessage
                ]);
            } else {
                return response()->json(['message' => 'Payment failed.'], 400);
            }
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
