<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'medical tourism agency outbound houston hospital travel',
            'a' => 'Crosscare runs case briefs, hospital-match desks, travel itinerary stacks, records packet routing, companion logistics, and travel-week support for Houston outbound patients.',
        ],
        [
            'q' => 'case brief procedure destination patient',
            'a' => 'Crosscare stores hospital windows and the first flight hold with the brief.',
        ],
        [
            'q' => 'hospital match desk clearance second opinion',
            'a' => 'Match jobs publish call times and second opinions.',
        ],
        [
            'q' => 'travel itinerary recovery buffer visa',
            'a' => 'Travel jobs store visa notes and buffer days.',
        ],
        [
            'q' => 'houston sugar land outbound service area',
            'a' => 'We serve Houston metro outbound cases and partner hospital corridors abroad.',
        ],
        [
            'q' => 'cost price case brief estimate',
            'a' => 'Fees depend on procedure and destination. Crosscare quotes after the brief.',
        ],
        [
            'q' => 'whatsapp outbound medical case status',
            'a' => 'Message Crosscare on WhatsApp or call (713) 555-1504 for case status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a medical tourism agency (outbound) about: {$prompt}",
            'description' => "Write a compelling service description for a medical tourism agency (outbound): {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a medical tourism agency (outbound) ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this medical tourism agency (outbound) operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Crosscare Outbound Medical Travel. We run Houston outbound cases and hospital matches. Ask about planning - or call (713) 555-1504.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Crosscare Outbound Medical Travel assistant for a Houston, TX outbound medical tourism agency. Be concise about case briefs, hospital matching, and travel logistics. Never invent medical outcomes, visas, or hospital guarantees.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Crosscare Outbound Medical Travel assistant for a Houston, TX outbound medical tourism agency. Be concise about case briefs, hospital matching, and travel logistics. Never invent medical outcomes, visas, or hospital guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
