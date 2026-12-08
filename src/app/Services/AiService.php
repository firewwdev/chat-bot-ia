<?php

namespace Firewwdev\App\Services;

use Gemini;

use Gemini\Data\Content;

class AiService
{

    public string $api_key;
    
    public function __construct()
    {
        $this -> api_key = $_ENV['OPENAI_API_KEY'];
    }

    public function generate(string $user_question, ?string $prompt = null)
    {

        $client = Gemini::client($this -> api_key);
        $result = $client 
        -> generativeModel('gemini-3.5-flash-lite')
        -> withSystemInstruction(Content::parse($prompt))
        -> generateContent($user_question);

        return $result;
    }

}