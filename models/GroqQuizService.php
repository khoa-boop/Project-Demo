<?php
class GroqQuizService {
    private $apiKey;
    private $apiUrl = "https://api.groq.com/openai/v1/chat/completions";

    public function __construct() {
        $this->apiKey = defined('GROQ_API_KEY') ? GROQ_API_KEY : '';
    }

    public function generateFullPlacementTest() {
        return $this->getBackupQuestions();
    }

    public function gradeEssay($topic, $userInput) {
        if (empty($this->apiKey)) return ['score' => 5, 'comment' => 'Service Unavailable'];

        $prompt = "Topic: $topic\nStudent Answer: $userInput\n\nTask: Grade this on a scale of 0 to 10 based on IELTS criteria. Return JSON ONLY: {\"score\": 6.5, \"comment\": \"...\"}";
        
        $data = [
            "model" => "llama-3.3-70b-versatile",
            "messages" => [
                ["role" => "system", "content" => "You are an IELTS Examiner. Return JSON only."],
                ["role" => "user", "content" => $prompt]
            ],
            "temperature" => 0.3, 
            "response_format" => ["type" => "json_object"]
        ];

        $res = $this->callApi($data);
        if ($res) {
            $json = json_decode($res, true);
            if (isset($json['choices'][0]['message']['content'])) {
                return json_decode($json['choices'][0]['message']['content'], true);
            }
        }
        return ['score' => 5, 'comment' => 'AI Grading failed.'];
    }

    private function callApi($data) {
        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $this->apiKey, "Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $res = curl_exec($ch);
        curl_close($ch);
        return $res;
    }

    // --- BỘ ĐỀ CẬP NHẬT ---
    private function getBackupQuestions() {
        // 1. READING: (ĐÃ CẬP NHẬT BÀI MỚI: Artificial Light)
        $reading = [
            [
                'passage' => "The Effects of Artificial Light on Human Sleep\n\nArtificial light has become an unavoidable part of modern life. Streetlights, electronic screens, and indoor lighting allow people to remain active long after sunset. However, scientific research has shown that prolonged exposure to artificial light can significantly affect human sleep patterns.\n\nThe human body follows a natural 24-hour cycle known as the circadian rhythm, which regulates sleep and wakefulness. This rhythm is strongly influenced by natural light. When darkness falls, the brain releases melatonin, a hormone that signals the body to prepare for sleep. Exposure to artificial light at night, especially blue light emitted by smartphones and computers, can suppress melatonin production and delay sleep.\n\nSeveral studies have found that individuals who use electronic devices before bedtime often experience shorter sleep duration and poorer sleep quality. As a result, they may feel tired during the day, have difficulty concentrating, and show reduced cognitive performance. In the long term, chronic sleep disruption has been linked to more serious health issues, including weakened immune function and increased risk of cardiovascular disease.\n\nResearchers suggest that reducing exposure to artificial light in the evening may improve sleep quality. Simple measures such as dimming indoor lights, avoiding screens before bedtime, and using night-mode settings on electronic devices can help maintain a healthier sleep cycle.\n\nIn summary, while artificial light provides many practical benefits, its impact on human sleep should not be underestimated. Greater awareness of how light affects the body may encourage people to adopt habits that support better sleep and overall health.",
                'questions' => [
                    [
                        'q' => '1. What is the main purpose of the passage?', 
                        'opts' => ['A. To compare different lighting technologies', 'B. To explain how artificial light affects human sleep', 'C. To criticise the use of electronic devices', 'D. To describe biological hormones'], 
                        'correct' => 'B. To explain how artificial light affects human sleep'
                    ],
                    [
                        'q' => '2. The circadian rhythm mainly controls:', 
                        'opts' => ['A. Muscle growth', 'B. Body temperature only', 'C. Sleep and wakefulness', 'D. Blood circulation'], 
                        'correct' => 'C. Sleep and wakefulness'
                    ],
                    [
                        'q' => '3. Melatonin is released when:', 
                        'opts' => ['A. The environment becomes dark', 'B. Blue light is present', 'C. Electronic devices are used', 'D. Physical activity increases'], 
                        'correct' => 'A. The environment becomes dark'
                    ],
                    [
                        'q' => '4. Why does blue light cause sleep disruption?', 
                        'opts' => ['A. It increases eye strain', 'B. It keeps the brain active', 'C. It delays the production of melatonin', 'D. It damages the nervous system'], 
                        'correct' => 'C. It delays the production of melatonin'
                    ],
                    [
                        'q' => '5. Research shows that people who use screens before bed often:', 
                        'opts' => ['A. Sleep for longer periods', 'B. Experience poorer sleep quality', 'C. Fall asleep more quickly', 'D. Wake up earlier than usual'], 
                        'correct' => 'B. Experience poorer sleep quality'
                    ],
                    [
                        'q' => '6. What daytime effect of insufficient sleep is mentioned?', 
                        'opts' => ['A. Improved creativity', 'B. Reduced appetite', 'C. Difficulty concentrating', 'D. Increased physical energy'], 
                        'correct' => 'C. Difficulty concentrating'
                    ],
                    [
                        'q' => '7. Chronic sleep disruption may lead to:', 
                        'opts' => ['A. A stronger immune system', 'B. Cardiovascular disease', 'C. Better emotional control', 'D. Lower stress levels'], 
                        'correct' => 'B. Cardiovascular disease'
                    ],
                    [
                        'q' => '8. The word “suppress” in paragraph 2 is closest in meaning to:', 
                        'opts' => ['A. Reduce', 'B. Control', 'C. Replace', 'D. Support'], 
                        'correct' => 'A. Reduce'
                    ],
                    [
                        'q' => '9. Which of the following is NOT recommended by researchers?', 
                        'opts' => ['A. Dimming indoor lighting', 'B. Avoiding screens before bedtime', 'C. Using night-mode on devices', 'D. Increasing exposure to artificial light at night'], 
                        'correct' => 'D. Increasing exposure to artificial light at night'
                    ],
                    [
                        'q' => '10. What is the writer’s overall attitude toward artificial light?', 
                        'opts' => ['A. Entirely negative', 'B. Strongly supportive', 'C. Neutral and uninterested', 'D. Balanced and cautious'], 
                        'correct' => 'D. Balanced and cautious'
                    ]
                ]
            ]
        ];

        // 2. LISTENING
        $listening = [
            // PART 1: You've Changed! (Peter & Anna)
            [
                'audio' => 'assets/audio/placement/part1.mp3', 
                'transcript' => "[Transcript unavailable for audio file]",
                'questions' => [
                    ['q' => '1. When did Peter and Anna last see each other?', 'opts' => ['A. Last week', 'B. Two years ago', 'C. Four years ago', 'D. Last year'], 'correct' => 'C. Four years ago'],
                    ['q' => '2. What has Peter stopped wearing?', 'opts' => ['A. Red-framed glasses', 'B. A suit', 'C. Contact lenses', 'D. A hat'], 'correct' => 'A. Red-framed glasses'],
                    ['q' => '3. Why did Peter cut his long hair?', 'opts' => ['A. His boss asked him to', 'B. It was hard to take care of', 'C. Anna didn\'t like it', 'D. It was out of fashion'], 'correct' => 'B. It was hard to take care of'],
                    ['q' => '4. What is Peter’s current job?', 'opts' => ['A. A bookstore assistant', 'B. A sales manager', 'C. A software company employee', 'D. A teacher'], 'correct' => 'C. A software company employee'],
                    ['q' => '5. Which statement about Anna is TRUE?', 'opts' => ['A. She still lives near her old apartment', 'B. She hasn’t changed her job', 'C. She works in her father’s company', 'D. She lives far from her workplace'], 'correct' => 'C. She works in her father’s company']
                ]
            ],
            
            // PART 2: A talk about motivation
            [
                'audio' => 'assets/audio/placement/part2.mp3',
                'transcript' => "[Transcript unavailable for audio file]",
                'questions' => [
                    ['q' => 'In Sam Glucksberg’s experiment, what was offered to one group of participants?', 'opts' => ['A. A reward for finishing fast', 'B. Extra time to solve the problem', 'C. No incentive at all', 'D. A punishment for finishing slow'], 'correct' => 'A. A reward for finishing fast'],
                    ['q' => 'How did the group with rewards perform compared to the group without rewards?', 'opts' => ['A. They solved the problem much faster', 'B. They performed the same', 'C. They took three and a half minutes longer', 'D. They gave up immediately'], 'correct' => 'C. They took three and a half minutes longer'],
                    ['q' => 'According to the talk, incentives work well for which type of tasks?', 'opts' => ['A. Complex and creative tasks', 'B. Simple, mechanical tasks like chopping wood', 'C. All tasks equally well', 'D. Academic tasks only'], 'correct' => 'B. Simple, mechanical tasks like chopping wood'],
                    ['q' => 'What did Dan Ariely’s study reveal about larger rewards?', 'opts' => ['A. They had no effect on performance', 'B. They improved performance on simple tasks only', 'C. They made people perform worse on complex tasks', 'D. They always improved performance'], 'correct' => 'C. They made people perform worse on complex tasks'],
                    ['q' => 'What is suggested as an effective way to motivate people for creative jobs?', 'opts' => ['A. Giving workers more freedom in how, when and where they work', 'B. Offering bigger bonuses and promotions', 'C. Timing employees and comparing their results', 'D. Increasing strict supervision'], 'correct' => 'A. Giving workers more freedom in how, when and where they work']
                ]
            ]
        ];

        // 3. WRITING
        $writing = [
            'topic' => "In an increasingly interconnected world, some argue that national cultures are being eroded by globalisation, while others contend that it enriches cultural diversity. Discuss both views and give your own opinion. (Write at least 250 words)"
        ];

        // 4. SPEAKING
        $speaking = [
            'topic' => "Describe a book, film, or artwork that has significantly influenced your thinking.\n" .
                       "You should say:\n" .
                       "- What it is and what it is about\n" .
                       "- When and how you encountered it\n" .
                       "- How it changed your perspective or beliefs\n" .
                       "And explain why its influence has been lasting."
        ];

        return [
            'reading' => $reading,
            'listening' => $listening,
            'writing' => $writing,
            'speaking' => $speaking
        ];
    }
}
?>