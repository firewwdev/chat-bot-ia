<?php

namespace Firewwdev\App\Services;

use Gemini;
use Gemini\Data\Content;
use Gemini\Data\GenerationConfig;
use Gemini\Enums\ResponseMimeType;

class IntentClassifier
{

    public string $api_key;
    
    public function __construct()
    {
        $this -> api_key = $_ENV['OPENAI_API_KEY'];
    }

    public function classify(string $user_question): string
    {
        
        $client = Gemini::client($this -> api_key);
        $result = $client 
        -> generativeModel('gemini-3.5-flash-lite')
        -> withSystemInstruction(
            Content::parse('Você é um classificador de intenções de um chatbot de atendimento.

                    Classifique as mensagens em:
                    SUPPORT: assuntos relacionados ao atendimento.
                    OUT_OF_SCOPE: assuntos fora do atendimento.
                    HUMAN: solicitações para falar com um humano.

                    Retorne somente uma dessas três categorias.'
            )
        )
        // -> withGenerationConfig(
        //     new GenerationConfig(responseMimeType: ResponseMimeType::APPLICATION_JSON)
        // )
        -> generateContent($user_question);

        return $result -> text();

    }

}