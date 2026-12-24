<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RAG\RagChatController;
use App\Http\Middleware\VerifyImsAgentToken;
use App\Http\Controllers\Api\RAG\RagDocumentController;

Route::middleware('auth:sanctum')->prefix('rag')->group(function () {
    Route::get('/test-rag=-documents', [RagDocumentController::class, 'index']);
    Route::get('/documents', [RagDocumentController::class, 'index']);
    Route::post('/documents', [RagDocumentController::class, 'store']);
    Route::get('/documents/{id}', [RagDocumentController::class, 'show']);
    Route::delete('/documents/{id}', [RagDocumentController::class, 'destroy']);
});

Route::middleware(VerifyImsAgentToken::class)
    ->prefix('imsagent')
    ->group(function() {
        Route::post('/chat', [RagChatController::class, 'chat'])->name('imsagent.chat');
});