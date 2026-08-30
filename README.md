🛡️ Sovereign AI Engine

Version: 4.1
License: MIT
Stack: PHP, JavaScript (ES6+), Ollama, Tailwind CSS

A local, self-healing AI analysis pipeline that uses a Generator-Critic loop to produce high-quality, objective, and precise outputs. Built for privacy, running entirely on your local machine via Ollama and PHP.

Unlike standard chatbots that provide "safe" but often vague answers, the Sovereign Engine forces the AI to audit its own work against specific criteria (Objective, Concise, or Technical) until it meets a high standard of quality.

Lightweight and efficient. The PHP backend is stateless per request, and Ollama handles concurrent inference, allowing multiple users or sessions to interact with the engine simultaneously without conflict.
✨ Key Features

    🔒 100% Local & Private: No data leaves your machine. All inference happens via Ollama on localhost.
    🔄 Self-Healing Loop: The system doesn't just generate text. It critiques it. If the output is vague, biased, or too wordy, the system automatically rewrites it until it passes the audit.
    👁️ Multi-Lens Verification: Choose how you want the AI to judge itself:
        Objective: Forces the AI to take a clear stance and avoid "corporate fluff" or evasive disclaimers.
        Concise: Acts as a ruthless editor, stripping bullet points, headers, and fluff to provide dense, direct answers.
        Technical: Demands precise terminology, specific mechanisms, and logical consistency. Penalizes vague generalizations.
    📁 Multi-File Document Ingestion: Upload local .txt, .md, .log, .php, .html, .js, or .css files to ground the AI in specific context (RAG-lite).
    🧠 Dynamic Model Discovery: Automatically detects which LLMs are installed in your Ollama instance. No hardcoding required.
    🎭 Role Assignment: Select any installed model as the Generator (Writer) and a different model as the Validator (Critic).
    🎨 Creative/Narrative Mode: Toggle this to analyze literary, narrative, or subjective text without penalizing metaphorical language or emotional tone.
    ⚡ Real-Time Telemetry: Watch the "thought process" live. See the initial draft, the critic’s score, and the final verified output in real-time via Server-Sent Events (SSE).
    💾 Persistent Configuration: Your model selections and lens preferences are saved in browser cookies, so you don't have to reset them every time you refresh.
    🛡️ Anti-Stall & Anti-Recursive Logic: Built-in safeguards prevent the AI from "chatting" back, asking for clarification, or recursively critiquing its own previous bad answers instead of the source document.

🛠️ Requirements

    Ollama: Must be installed and running on your machine.
        Download Ollama
    PHP Server: Any local web server with PHP 7.4+ (e.g., XAMPP, WAMP, MAMP, or a simple php -S server).
    LLM Models: At least one model pulled in Ollama. Recommended pairs for best results:
        Generator (Writer): mistral-nemo, llama3.1, qwen2.5-coder, phi3
        Validator (Critic): llama3.1, gemma2 (Smaller/faster models work best here for speed)

🚀 Installation

    Clone the Repository
    bash

    git clone https://github.com/rothlis18/sovereign-ai-engine.git
    cd sovereign-ai-engine

    Start Ollama
    Ensure Ollama is running in a terminal.
    bash

    ollama serve

    Pull Models
    Pull your preferred models. For example:
    bash

    ollama pull mistral-nemo
    ollama pull llama3.1

    Run the PHP Server
    Navigate to the project directory and start a local server:
    bash

    php -S localhost:8000

    Access the Interface
    Open your browser and go to:
    text

    http://localhost:8000

📖 How It Works

The engine operates on a Generator-Critic Loop:

    Input: You provide a prompt (and optionally multiple documents).
    Generation: The Generator model (e.g., Mistral) writes a draft response.
    Critique: The Validator model (e.g., Llama) evaluates the draft against the selected Lens (Objective/Concise/Technical).
    Scoring: The Validator returns a score (0-100) and a specific critique.
    Looping:
        If Score >= 70 (or >= 60 in later loops): The process stops, and the output is accepted.
        If Score < 70: The Generator receives the critique and is forced to rewrite the response, addressing the specific flaws identified.
    Output: The final, verified text is displayed, and you can download it as a Markdown file.

⚙️ Configuration Tips

    Model Pairing: For the best results, use a "smart" model (like mistral-nemo or qwen2.5-coder) as the Generator, and a fast, instruction-following model (like llama3.1) as the Validator.
    Creative Mode: Only enable this when analyzing or generating creative/narrative text. For factual or technical queries, leave it disabled to ensure strict accuracy.
    Determinism: Keep "Deterministic" checked if you want consistent, repeatable results. Uncheck it to allow for more creative variance.
    File Persistence: The uploaded documents remain selected as long as you don't manually remove them. This allows you to tweak your prompt and re-run the analysis on the same context without re-uploading.
    Context Limit: The engine has a safety limit of 50,000 characters for ingested documents. If you select more files than this limit, the excess files will be ignored to prevent context window overflow.

🎥 In Action
## 🎥 In Action

### The Self-Healing Loop
Watch as the engine critiques its own output and refines the answer in real-time. Note the transition from a generic "Textbook" answer (Loop 1, Red) to a specific, technical analysis (Loop 2, Green).

![Self-Healing Telemetry Demo](sovereign_process.gif)

### Local Hardware Utilization (Windows Server)
Proof that the inference is happening locally on the server hardware. Notice the GPU/CPU spike correlating with the AI processing loop.

![Server Hardware Usage](server_sovereign_process.gif)



How It Works

    Loop 1: The Generator produces a draft. The Critic scores it low due to vagueness.
    Loop 2: The Generator rewrites the response based on the Critic's specific feedback.
    Result: The system outputs a verified, high-quality response.

⚠️ Usage Note: Code Reviews & Deep Analysis

Important for Developers:
While the Sovereign AI Engine is excellent for summarizing, refining arguments, and analyzing specific logic blocks, it relies on local LLMs (typically 7B-14B parameters).

    For Specific Questions (Recommended): Ask targeted questions like "Check the error handling in the fetch function" or "Analyze the logic of this specific loop." The engine will perform very well here.
    For Full Architectural Reviews (Limitation): Asking the engine to "Review this entire codebase" may result in generic, best-practice advice that lacks deep context. Local models of this size often struggle to provide line-specific architectural critiques for large, complex systems without hallucinating. For full codebase audits, consider using a larger cloud-based model or a specialized static analysis tool.

📄 License

MIT License - Free to use, modify, and distribute.
🤝 Contributing

Pull requests are welcome! If you have ideas for new "Lenses" or improvements to the self-healing logic, please open an issue or submit a PR.
