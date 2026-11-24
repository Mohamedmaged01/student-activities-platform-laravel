<?php

namespace App\Http\Controllers\Api;

use App\Support\AssistantKnowledge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssistantApiController extends ApiController
{
    public function ask(Request $request): JsonResponse
    {
        $question = trim((string) $request->input('question', ''));
        $locale = $request->input('locale') === 'en' ? 'en' : 'ar';

        if ($question === '') {
            return response()->json([
                'ok' => false,
                'message' => $locale === 'ar' ? 'يرجى كتابة سؤال قبل الإرسال.' : 'Please enter a question before sending.',
            ], 400);
        }

        $matched = AssistantKnowledge::find($question, $locale);

        if ($matched) {
            return response()->json([
                'ok' => true,
                'found' => true,
                'answer' => $matched['answer'],
                'suggestion' => $matched['question'],
            ]);
        }

        return response()->json([
            'ok' => true,
            'found' => false,
            'answer' => $locale === 'ar'
                ? 'لم أجد إجابة مباشرة لهذا السؤال داخل قاعدة المعرفة الحالية. يمكنك التواصل مع فريق الدعم عبر البريد support@platform.edu.sa أو الهاتف 055343822 أو من خلال صفحة الدعم والمساعدة.'
                : 'I could not find a direct answer in the current knowledge base. You can contact support via support@platform.edu.sa, phone 055343822, or the Support page.',
            'contacts' => [
                'email' => 'support@platform.edu.sa',
                'phone' => '055343822',
                'supportUrl' => "/{$locale}/support",
            ],
        ]);
    }
}
