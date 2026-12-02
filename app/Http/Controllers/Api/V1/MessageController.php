<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\MessageRequest;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class MessageController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ContactMessageResource::collection(ContactMessage::latest('id')->paginate(15));
    }

    public function show(ContactMessage $message): ContactMessageResource
    {
        return new ContactMessageResource($message);
    }

    public function update(MessageRequest $request, ContactMessage $message): ContactMessageResource
    {
        if ($request->boolean('is_read')) {
            $message->markAsRead();
        } else {
            $message->markAsUnread();
        }

        return new ContactMessageResource($message);
    }

    public function destroy(ContactMessage $message): Response
    {
        $message->delete();

        return response()->noContent();
    }
}
