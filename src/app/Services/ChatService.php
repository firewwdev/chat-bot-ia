<?php

namespace Firewwdev\App\Services;

use Gemini;
use Firewwdev\App\Services\IntentClassifier;
use Firewwdev\App\Services\AiService;

class ChatService
{
    
    private string $business_prompt;

    public function __construct(
        private IntentClassifier $intentClassifier,
        private AiService $aiService,
    )
    {
        $this -> business_prompt = require __DIR__ . '/../Config/business.php';
    }

    public function AiResponse(string $user_question)
    {

        $intent = $this -> intentClassifier -> classify($user_question);

        return match($intent) {
            'SUPPORT' => $this -> aiService -> generate($user_question, $this -> business_prompt) -> text(),
            'OUT_OF_SCOPE' => 'Posso te ajudar apenas com assuntos relacionados ao atendimento.',
            'HUMAN' => 'Vou encaminhar você para um atendente.',
            default => 'Não consegui compreender sua solicitação.'
        };

    }

}