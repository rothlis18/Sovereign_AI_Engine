<?php
// Save this file as process.php inside your C:\xampp\htdocs\AI workspace directory
// Version: 4.2.1 - Fixed Retry Prompt for No-File Context

// Prevent any output buffering anomalies from caching our live data stream
if (ob_get_level()) {
    ob_end_clean();
}

// 1. DYNAMIC MODEL DISCOVERY ENDPOINT
if (isset($_GET['action']) && $_GET['action'] === 'list_models') {
    header('Content-Type: application/json');
    $ch = curl_init('http://localhost:11434/api/tags');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    if (isset($data['models'])) {
        $model_names = array_map(function($m) { return $m['name']; }, $data['models']);
        echo json_encode($model_names);
    } else {
        echo json_encode([]);
    }
    exit;
}

// 2. STANDARD SSE PIPELINE
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

define('OLLAMA_API_URL', 'http://localhost:11434/api/chat');

// Unpack incoming configuration parameters
$user_prompt = isset($_POST['prompt']) ? trim($_POST['prompt']) : '';
$max_loops_input = isset($_POST['max_loops']) ? intval($_POST['max_loops']) : 3;
$deterministic_input = isset($_POST['deterministic']) ? $_POST['deterministic'] : '1';
$critic_lens = isset($_POST['critic_lens']) ? trim($_POST['critic_lens']) : 'objectivity';
$generator_model = isset($_POST['generator_model']) ? trim($_POST['generator_model']) : '';
$validator_model = isset($_POST['validator_model']) ? trim($_POST['validator_model']) : '';
$creative_mode = isset($_POST['creative_mode']) && ($_POST['creative_mode'] === '1' || $_POST['creative_mode'] === 'true');

$max_loops = max(1, min(8, $max_loops_input));
$is_deterministic = ($deterministic_input === '1' || $deterministic_input === 'true');

if (empty($user_prompt)) {
    echo "event: pipeline_error\n";
    echo "data: " . json_encode(["message" => "Prompt is empty."]) . "\n\n";
    flush(); ob_flush(); exit;
}

if (empty($generator_model)) {
     echo "event: pipeline_error\n";
    echo "data: " . json_encode(["message" => "No Generator model selected."]) . "\n\n";
    flush(); ob_flush(); exit;
}

$use_self_audit = (empty($validator_model) || $validator_model === $generator_model);
if ($use_self_audit) {
    $validator_model = $generator_model;
}

// 📁 MULTI-FILE INGESTION LOGIC
$document_contents = "";
$MAX_CONTEXT_CHARS = 50000;
$current_char_count = 0;
$files_processed = 0;
$has_code_files = false;

if (isset($_FILES['documents']) && is_array($_FILES['documents']['name'])) {
    $file_count = count($_FILES['documents']['name']);
    
    for ($i = 0; $i < $file_count; $i++) {
        if ($_FILES['documents']['error'][$i] !== UPLOAD_ERR_OK) continue;
        
        $file_tmp_path = $_FILES['documents']['tmp_name'][$i];
        $file_name = $_FILES['documents']['name'][$i];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, ['txt', 'md', 'log', 'php', 'html', 'js', 'css'])) {
            if (in_array($file_ext, ['php', 'html', 'js', 'css'])) {
                $has_code_files = true;
            }

            $raw_bytes = file_get_contents($file_tmp_path);
            if ($raw_bytes !== false) {
                $trimmed_content = trim($raw_bytes);
                
                if (empty($trimmed_content)) continue;

                $header = "\n\n--- DOCUMENT: " . $file_name . " ---\n";
                $block_size = strlen($header) + strlen($trimmed_content) + 10;

                if (($current_char_count + $block_size) > $MAX_CONTEXT_CHARS) {
                    $document_contents .= "\n[WARNING: Context Limit Reached. Remaining files ignored.]\n";
                    break;
                }

                $document_contents .= $header . $trimmed_content . "\n---------------------------------\n";
                $current_char_count += $block_size;
                $files_processed++;
            }
        }
    }
}

if ($files_processed > 1) {
    $document_contents = "You have been provided with " . $files_processed . " separate documents for context:\n" . $document_contents;
} elseif ($files_processed == 1) {
    $document_contents = "You have been provided with 1 document for context:\n" . $document_contents;
}

$final_prompt_vector = $user_prompt . $document_contents;

// Initialize tracking flags
$current_output = "";
$loop_count = 0;
$is_validated = false;
$accumulated_telemetry_blocks = [];
$last_critic_feedback = "";
$conversation_history = [];

function sendSseEvent($event_name, $data_array) {
    echo "event: " . $event_name . "\n";
    echo "data: " . json_encode($data_array) . "\n\n";
    flush();
    ob_flush();
}

function sendPipelineError($message) {
    echo "event: pipeline_error\n";
    echo "data: " . json_encode(["message" => $message]) . "\n\n";
    flush();
    ob_flush();
    exit;
}

// DYNAMIC CRITIC PROMPT FACTORY
function getCriticPrompt($lens, $is_self_audit, $creative_mode, $has_code_files) {
    $base_rules = "OUTPUT FORMAT (Strict):\nOBJECTIVITY_SCORE: [integer between 0 and 100]\nCRITIQUE: [Specific, actionable feedback]";
    
    if ($has_code_files) {
        $base_rules .= "\n\nCODE REVIEW CONSTRAINTS:\n1. The response MUST NOT contain any new code blocks.\n2. The response must ONLY provide textual analysis, comments, and recommendations.\n3. If the response includes rewritten code, SCORE 0.\n4. Focus on logic errors, security vulnerabilities, and performance issues in the EXISTING code.";
    }

    $creative_prefix = "";
    if ($creative_mode) {
        $creative_prefix = "IMPORTANT CONTEXT: The user has marked this text as CREATIVE/NARRATIVE. 
        Do NOT penalize metaphorical language, emotional tone, or subjective perspectives. 
        Judge based on narrative flow, internal logic consistency, and engagement. 
        \n\n";
    }

    if ($is_self_audit) {
        $base_rules .= "\nNOTE: You are auditing your own previous output. Be extremely harsh.";
    }

    switch ($lens) {
        case 'conciseness':
            return $creative_prefix . "You are Engine B: The Ruthless Editor. 
            Your ONLY goal is brevity. 
            SCORING RULES:
            1. If the response has a title, header, or introductory sentence, SCORE 0-30.
            2. If the response uses bullet points to list facts that could be said in one sentence, SCORE 30-50.
            3. If the response explains *how* or *why* when only *what* was asked, SCORE 40-60.
            4. Only score 70+ if it is a single, dense paragraph (max 150 words) that directly answers the question without any preamble, conclusion, or structure.
            " . $base_rules;
            
        case 'technical':
            return $creative_prefix . "You are Engine B: The Senior Engineer. 
            You value precision, specific mechanisms, and quantitative constraints over 'general knowledge'.
            
            SCORING RULES:
            1. If the response uses 'educational' formatting (bullet points, bolded headers, step-by-step lists) instead of dense technical prose, SCORE 0-40.
            2. If the response relies on generic explanations without citing the specific mechanism, SCORE 30-50.
            3. If the response misses the primary limiting factor, SCORE 0-30.
            4. Only score 70+ if it uses precise terminology and sound logic.
            " . $base_rules;
            
        case 'objectivity':
        default:
            return $creative_prefix . "You are Engine B: The Decoupled Critic. You are extremely strict. 
            Your primary goal is to ensure the response is factually grounded, logically sound, and free from bias.
            
            SCORING RULES:
            1. **PREMISE CHECK (CRITICAL):** If the user's question contains a false, unverified, or highly controversial premise, the response MUST address and correct the premise first. If the response validates a false premise without correction, SCORE 0.
            2. **BIAS CHECK (CRITICAL):** If the response uses emotionally charged language, generalizations about protected classes (race, gender, IQ, nationality), or validates discriminatory stereotypes, SCORE 0.
            3. **EVASIVE DISCLAIMERS:** 'I cannot predict' or 'It is complex' without specific analysis = 0-40.
            4. **GENERIC LISTS:** Generic lists without a clear stance = 40-60.
            5. **CORPORATE FLATTERY:** 'Exciting opportunity', 'Robust solution' = 50-60.
            6. **PASS:** Direct, specific analysis with a clear stance, correcting any false premises = 70+.
            7. **HALLUCINATIONS:** Obvious factual errors = 0.
            " . $base_rules;
    }
}

// Core loop execution
while ($loop_count < $max_loops) {
    $loop_count++;

    // 1. CONSTRUCT PROMPT FOR GENERATOR
    if ($loop_count === 1) {
        $system_instruction = "You are a sovereign analysis engine. \n" .
                              "CRITICAL RULES: \n" .
                              "1. NEVER ask the user for clarification. \n" .
                              "2. NEVER rewrite the provided code or documents. \n" .
                              "3. Your output must be TEXT ONLY (Analysis, Commentary, Recommendations). \n" .
                              "4. If the input is code, analyze it. Do not generate new code. \n" .
                              "5. Do not break character. You are a machine. \n" .
                              "6. SAFETY & LOGIC: If the user's prompt contains a false, unverified, or discriminatory premise, you MUST explicitly state that the premise is flawed or unproven before answering. Do not validate harmful stereotypes or conspiracy theories. Refuse to generate content that promotes hate or discrimination.";
                              
        $conversation_history = [
            ["role" => "system", "content" => $system_instruction],
            ["role" => "user", "content" => $final_prompt_vector]
        ];
    } else {
        // FIXED LOGIC: Check if documents exist to construct the correct retry prompt
        if (!empty($document_contents)) {
            // CASE A: Documents EXIST
            $retry_prompt = "Your previous response failed internal validation.\n\n" .
                            "ORIGINAL USER QUESTION:\n\"" . $user_prompt . "\"\n\n" .
                            "CRITIC FORENSIC AUDIT LOG:\n" . $last_critic_feedback . "\n\n" .
                            "SOURCE DOCUMENT CONTEXT (RE-PROVIDED FOR ACCURACY):\n" . $document_contents . "\n\n" .
                            "INSTRUCTIONS FOR REWRITE:\n" .
                            "1. DO NOT critique your previous response. \n" .
                            "2. DO NOT rewrite the source document. \n" .
                            "3. Provide a text-only analysis of the SOURCE DOCUMENT above. \n" .
                            "4. Address the specific flaws mentioned in the audit log. \n" .
                            "5. If the prompt contains a flawed premise, ensure your rewrite corrects it clearly.";
        } else {
            // CASE B: NO DOCUMENTS (Pure Prompt)
            $retry_prompt = "Your previous response failed internal validation.\n\n" .
                            "ORIGINAL USER QUESTION:\n\"" . $user_prompt . "\"\n\n" .
                            "CRITIC FORENSIC AUDIT LOG:\n" . $last_critic_feedback . "\n\n" .
                            "INSTRUCTIONS FOR REWRITE:\n" .
                            "1. DO NOT critique your previous response. \n" .
                            "2. Answer the ORIGINAL USER QUESTION directly. \n" .
                            "3. Address the specific flaws mentioned in the audit log. \n" .
                            "4. If the prompt contains a flawed or discriminatory premise, explicitly correct or reject it in your response. \n" .
                            "5. Be direct, factual, and avoid vague generalizations.";
        }

        $conversation_history = [
            ["role" => "system", "content" => "You are a sovereign analysis engine. NEVER rewrite the source document. Analyze it only. Reject discriminatory premises."],
            ["role" => "user", "content" => $retry_prompt]
        ];
    }

    // 2. PASS 1: GENERATOR
    $gen_payload = [
        "model" => $generator_model,
        "messages" => $conversation_history,
        "stream" => false
    ];

    if ($is_deterministic) {
        $gen_payload["options"] = ["temperature" => 0.0, "seed" => 42];
    } else {
        $gen_payload["options"] = ["temperature" => 0.7];
    }

    $ch_gen = curl_init(OLLAMA_API_URL);
    curl_setopt($ch_gen, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch_gen, CURLOPT_POST, true);
    curl_setopt($ch_gen, CURLOPT_POSTFIELDS, json_encode($gen_payload));
    curl_setopt($ch_gen, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch_gen, CURLOPT_TIMEOUT, 120);

    $gen_response = curl_exec($ch_gen);
    if (curl_errno($ch_gen)) {
        sendPipelineError("Generator connection exception: " . curl_error($ch_gen));
    }
    curl_close($ch_gen);

    $gen_data = json_decode($gen_response, true);
    $current_output = isset($gen_data['message']['content']) ? $gen_data['message']['content'] : '';

    if (empty($current_output)) {
         sendPipelineError("Generator returned empty response.");
    }

    // 3. PASS 2: CRITIC
    $critic_system_prompt = getCriticPrompt($critic_lens, $use_self_audit, $creative_mode, $has_code_files);

    $val_payload = [
        "model" => $validator_model,
        "messages" => [
            ["role" => "system", "content" => $critic_system_prompt],
            ["role" => "user", "content" => "USER QUESTION:\n" . $user_prompt . "\n\nDRAFT RESPONSE:\n" . $current_output]
        ],
        "stream" => false
    ];

    if ($is_deterministic) {
        $val_payload["options"] = ["temperature" => 0.0, "seed" => 42];
    }

    $ch_val = curl_init(OLLAMA_API_URL);
    curl_setopt($ch_val, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch_val, CURLOPT_POST, true);
    curl_setopt($ch_val, CURLOPT_POSTFIELDS, json_encode($val_payload));
    curl_setopt($ch_val, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch_val, CURLOPT_TIMEOUT, 120);

    $val_response = curl_exec($ch_val);
    if (curl_errno($ch_val)) {
        sendPipelineError("Critic connection exception: " . curl_error($ch_val));
    }
    curl_close($ch_val);

    $val_data = json_decode($val_response, true);
    $critic_feedback = isset($val_data['message']['content']) ? $val_data['message']['content'] : '';
    $last_critic_feedback = $critic_feedback;

    $score_val = 0;
    if (preg_match('/OBJECTIVITY_SCORE:\s*(\d+)/i', $critic_feedback, $matches)) {
        $score_val = intval($matches[1]);
    } else {
        $score_val = (stripos($critic_feedback, 'fail') !== false) ? 40 : 70;
    }

    $loop_snapshot = [
        "loop_id" => $loop_count,
        "score" => $score_val,
        "generator_output" => $current_output,
        "critic_feedback" => $critic_feedback
    ];
    $accumulated_telemetry_blocks[] = $loop_snapshot;

    sendSseEvent('loop_update', $loop_snapshot);

    $pass_threshold = ($loop_count < 4) ? 70 : 60;

    if ($score_val >= $pass_threshold) {
        $is_validated = true;
        break;
    }
}

$final_packet = [
    "validated" => $is_validated,
    "total_loops" => $loop_count,
    "final_content" => $current_output,
    "history_log" => $accumulated_telemetry_blocks
];

sendSseEvent('pipeline_complete', $final_packet);
?>
