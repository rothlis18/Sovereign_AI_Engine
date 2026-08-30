<!DOCTYPE html>
<html lang="en">
<link rel='shortcut icon' href='armoirie.png' type='image/x-icon' />
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sovereign AI Engine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #telemetry-terminal::-webkit-scrollbar { width: 6px; }
        #telemetry-terminal::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.1); }
        #telemetry-terminal::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        * { transition: all 0.2s ease; }
        .font-mono { font-family: 'SF Mono', 'Fira Code', 'Roboto Mono', monospace; }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 min-h-screen p-6 lg:p-8 flex flex-col items-center justify-start font-sans antialiased selection:bg-teal-500/30">
    
    <header class="w-full max-w-7xl bg-slate-900 border border-slate-800 rounded-xl p-5 shadow-2xl flex items-center justify-between mb-6">
        <div class="flex items-center space-x-3">
            <div class="relative">
                <div class="h-2.5 w-2.5 rounded-full bg-teal-500 animate-pulse"></div>
                <div class="absolute inline-flex -left-1 -top-1 h-4 w-4 rounded-full bg-teal-500 opacity-75 animate-ping"></div>
            </div>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-white">Sovereign AI Engine</h1>
                <p class="text-[11px] text-slate-500 font-medium uppercase tracking-wider">Local Multi-Agent Verification System</p>
            </div>
        </div>
        <div class="text-[10px] font-mono text-slate-600 hidden md:block">
            v4.1.1 | OLLAMA LINK
        </div>
    </header>

    <div class="w-full max-w-7xl grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        
        <!-- LEFT COLUMN -->
        <main class="w-full bg-slate-900 border border-slate-800 rounded-xl p-6 lg:p-8 shadow-2xl">
            <form id="payload-form" enctype="multipart/form-data" class="space-y-6">
                
                <!-- PROMPT -->
                <div class="space-y-2">
                    <label for="prompt" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Prompt Vector</label>
                    <textarea id="prompt" name="prompt" rows="5" required class="w-full bg-slate-950 border border-slate-800 rounded-lg p-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-teal-500/50 focus:ring-1 focus:ring-teal-500/20 resize-none leading-relaxed transition-colors" placeholder="Enter your query or upload documents to analyze..."></textarea>
                </div>

                <!-- ENGINE CONFIG -->
                <div class="bg-slate-950/50 border border-slate-800 rounded-xl p-5 space-y-5">
                    <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                        <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Engine Configuration</h3>
                        <span id="model-status" class="text-[10px] font-mono text-slate-500">Loading...</span>
                    </div>

                    <div class="overflow-x-auto">
                        <div id="model-table-container" class="min-h-[100px]"></div>
                    </div>

                    <!-- Settings Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Critic Lens</label>
                            <div class="flex flex-col space-y-1.5">
                                <label class="flex items-center space-x-2 cursor-pointer group">
                                    <input type="radio" name="critic_lens" value="objectivity" checked class="accent-teal-500 h-3.5 w-3.5">
                                    <span class="text-xs text-slate-300 group-hover:text-white">Objective / Anti-Bias</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer group">
                                    <input type="radio" name="critic_lens" value="conciseness" class="accent-teal-500 h-3.5 w-3.5">
                                    <span class="text-xs text-slate-300 group-hover:text-white">Concise / Direct</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer group">
                                    <input type="radio" name="critic_lens" value="technical" class="accent-teal-500 h-3.5 w-3.5">
                                    <span class="text-xs text-slate-300 group-hover:text-white">Technical Accuracy</span>
                                </label>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label for="max_loops" class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Max Loops</label>
                                <input type="number" id="max_loops" name="max_loops" min="1" max="8" value="3" class="w-16 bg-slate-900 border border-slate-800 rounded-lg p-1.5 text-center text-xs text-slate-200 focus:outline-none focus:border-teal-500/50">
                            </div>
                            <div class="flex items-center justify-between">
                                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Determinism</label>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="deterministic" name="deterministic" checked class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-teal-600"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between">
                                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Creative Mode</label>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="creative_mode" name="creative_mode" class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILE & DOWNLOAD -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div class="md:col-span-2">
                        <label for="document" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Document Context (Multi-Select)</label>
                        <input type="file" id="document" name="documents[]" accept=".txt,.md,.log,.php,.html,.js,.css" multiple class="w-full text-xs text-slate-400 bg-slate-950 border border-slate-800 rounded-lg cursor-pointer focus:outline-none focus:border-teal-500/50 file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-slate-800 file:text-teal-300 file:text-xs file:font-bold hover:file:bg-slate-700 transition-colors">
                    </div>
                    <div>
                        <button type="button" id="download-btn" disabled class="w-full bg-slate-800/50 hover:bg-slate-800 text-slate-500 border border-slate-700/50 px-4 py-2 rounded-lg font-bold text-[11px] uppercase tracking-wider transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-slate-800/50">Download MD</button>
                    </div>
                </div>

                <!-- SUBMIT -->
                <button type="submit" id="submit-btn" disabled class="w-full bg-teal-600/10 hover:bg-teal-600/20 border border-teal-500/30 text-teal-400 py-4 px-6 rounded-xl font-bold uppercase tracking-[0.2em] transition-all active:scale-[0.98] disabled:bg-slate-800/50 disabled:border-slate-700 disabled:text-slate-600 disabled:cursor-not-allowed">Enter Prompt Vector</button>
            </form>
        </main>

        <!-- RIGHT COLUMN -->
        <section id="telemetry-card" class="hidden w-full bg-slate-900 border border-slate-800 rounded-xl p-6 lg:p-8 shadow-2xl flex flex-col min-h-[400px]">
            <header class="border-b border-slate-800 pb-4 mb-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <span id="final-dot" class="h-2 w-2 rounded-full bg-amber-400 animate-ping"></span>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Real-Time Telemetry</h3>
                </div>
                <span id="stream-status" class="text-[10px] font-mono font-bold uppercase text-amber-400 tracking-wider">IDLE</span>
            </header>

            <div id="telemetry-terminal" class="flex-1 overflow-y-auto space-y-4 pr-2 mb-4 max-h-[500px]"></div>

            <div id="final-container" class="hidden border-t border-slate-800 pt-4">
                <h4 class="text-[11px] font-bold uppercase text-emerald-400 tracking-wider mb-2 flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Verified Output</span>
                </h4>
                <div id="final-output" class="text-sm text-slate-200 leading-relaxed whitespace-pre-wrap bg-slate-950 border border-slate-800 p-4 rounded-lg font-sans"></div>
            </div>
        </section>
    </div>

    <script>
        let activeResponseContent = "";
        let availableModels = [];
        let lastPromptState = ""; 

        function saveConfig() {
            const config = {
                generator: getSelectedRole('generator'),
                validator: getSelectedRole('validator'),
                lens: document.querySelector('input[name="critic_lens"]:checked')?.value || 'objectivity',
                creative: document.getElementById('creative_mode').checked,
                deterministic: document.getElementById('deterministic').checked
            };
            document.cookie = `ai_engine_config=${JSON.stringify(config)}; path=/; max-age=31536000`;
        }

        function loadConfig() {
            const name = "ai_engine_config=";
            const ca = document.cookie.split(';');
            for(let i=0;i<ca.length;i++) {
                let c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1);
                if (c.indexOf(name) !== -1) c = c.substring(name.length, c.length);
                return c;
            }
            return false;
        }

        function getSelectedRole(role) {
            const input = document.querySelector(`input[type="radio"][name="role_${role}"]:checked`);
            return input ? input.value : '';
        }

        function setDownloadButtonState(isEnabled) {
            const btn = document.getElementById('download-btn');
            if (isEnabled) {
                btn.disabled = false;
                btn.className = "w-full bg-emerald-600/10 hover:bg-emerald-600/20 border border-emerald-500/30 text-emerald-400 px-4 py-2 rounded-lg font-bold text-[11px] uppercase tracking-wider transition-all cursor-pointer";
            } else {
                btn.disabled = true;
                btn.className = "w-full bg-slate-800/50 text-slate-500 border border-slate-700/50 px-4 py-2 rounded-lg font-bold text-[11px] uppercase tracking-wider transition-all cursor-not-allowed";
            }
        }

        function updateSubmitButtonState() {
            const promptInput = document.getElementById('prompt');
            const submitBtn = document.getElementById('submit-btn');
            const hasContent = promptInput.value.trim().length > 0;
            if (hasContent) {
                submitBtn.disabled = false;
                submitBtn.innerText = "Execute Loop";
            } else {
                submitBtn.disabled = true;
                submitBtn.innerText = "Enter Prompt Vector";
            }
        }

        // NEW: FORCE CLEAR FILE INPUT BY REPLACING ELEMENT
        function resetFileInput() {
            const fileInput = document.getElementById('document');
            if (!fileInput) return;
            
            // Clone the element to create a fresh instance
            const clone = fileInput.cloneNode(true);
            
            // Replace the original with the clone
            fileInput.parentNode.replaceChild(clone, fileInput);
            
            // Note: We don't need to re-attach listeners to the file input itself
            // because the 'change' event bubbles up or we can rely on the form submission
            // reading the current value. However, if we had specific listeners on 'change',
            // we would need to re-attach them. In our current code, we don't have a 'change'
            // listener on the file input, so this is safe.
        }

        function handlePromptChange() {
            const currentPrompt = document.getElementById('prompt').value;
            
            // 1. Update Submit Button State
            updateSubmitButtonState();

            // 2. If prompt changes, force clear the file input
            if (currentPrompt !== lastPromptState) {
                resetFileInput();
                lastPromptState = currentPrompt;
                
                // Also reset the download state/output visibility as before
                setDownloadButtonState(false);
                document.getElementById('final-container').classList.add('hidden');
            }
        }

        document.getElementById('prompt').addEventListener('input', handlePromptChange);
        document.getElementById('creative_mode').addEventListener('change', saveConfig);
        document.getElementById('deterministic').addEventListener('change', saveConfig);

        async function init() {
            try {
                const response = await fetch('process.php?action=list_models');
                availableModels = await response.json();
                if (availableModels.length === 0) {
                    document.getElementById('model-status').innerText = "No models found.";
                    document.getElementById('model-table-container').innerHTML = '<p class="text-xs text-slate-500 text-center py-4">Install models in Ollama to begin.</p>';
                    return;
                }
                document.getElementById('model-status').innerText = `${availableModels.length} Models Loaded`;
                document.getElementById('model-table-container').innerHTML = buildModelTable();
                
                document.querySelectorAll('input[name^="role_"]').forEach(radio => {
                    radio.addEventListener('change', () => {
                        enforceExclusiveSelection(radio.name, radio.value);
                        saveConfig();
                    });
                });

                const saved = loadConfig();
                let configToApply = null;
                if (saved) {
                    try {
                        configToApply = JSON.parse(saved);
                        if (!availableModels.includes(configToApply.generator) || !availableModels.includes(configToApply.validator)) configToApply = null;
                    } catch (e) { configToApply = null; }
                }

                if (!configToApply) {
                    if (availableModels.length === 1) {
                        configToApply = { generator: availableModels[0], validator: availableModels[0], lens: 'objectivity', creative: false, deterministic: true };
                    } else {
                        configToApply = { generator: availableModels[0], validator: availableModels[availableModels.length - 1], lens: 'objectivity', creative: false, deterministic: true };
                    }
                }
                applyConfigToUI(configToApply);
            } catch (err) {
                document.getElementById('model-status').innerText = "Error Loading Models";
            }
        }

        function applyConfigToUI(config) {
            if (!config) return;
            if (config.lens) {
                const lensRadio = document.querySelector(`input[name="critic_lens"][value="${config.lens}"]`);
                if (lensRadio) lensRadio.checked = true;
            }
            if (config.creative !== undefined) document.getElementById('creative_mode').checked = config.creative;
            if (config.deterministic !== undefined) document.getElementById('deterministic').checked = config.deterministic;
            
            setTimeout(() => {
                if (config.generator) {
                    const genRadio = document.querySelector(`input[name="role_generator"][value="${config.generator}"]`);
                    if (genRadio) { genRadio.checked = true; enforceExclusiveSelection('role_generator', config.generator); }
                }
                if (config.validator) {
                    const valRadio = document.querySelector(`input[name="role_validator"][value="${config.validator}"]`);
                    if (valRadio && !valRadio.checked) { valRadio.checked = true; enforceExclusiveSelection('role_validator', config.validator); }
                }
            }, 50);
        }

        function buildModelTable() {
            let rows = '';
            availableModels.forEach(model => {
                rows += `<tr class="border-b border-slate-800/50 hover:bg-slate-800/30 transition-colors"><td class="p-3 text-xs font-medium text-slate-200 truncate max-w-[150px]" title="${model}">${model}</td><td class="p-3 text-center"><input type="radio" name="role_generator" value="${model}" class="accent-teal-500 h-4 w-4 cursor-pointer"></td><td class="p-3 text-center"><input type="radio" name="role_validator" value="${model}" class="accent-purple-500 h-4 w-4 cursor-pointer"></td></tr>`;
            });
            return `<table class="w-full text-left text-xs border-collapse"><thead class="bg-slate-900/80 text-slate-500 uppercase tracking-wider text-[10px]"><tr><th class="p-3 border-b border-slate-800">Model</th><th class="p-3 border-b border-slate-800 text-center">Generator</th><th class="p-3 border-b border-slate-800 text-center">Validator</th></tr></thead><tbody>${rows}</tbody></table>`;
        }

        function enforceExclusiveSelection(roleName, selectedValue) {
            const oppositeRole = (roleName === 'role_generator') ? 'role_validator' : 'role_generator';
            const oppositeInput = document.querySelector(`input[name="${oppositeRole}"][value="${selectedValue}"]`);
            if (oppositeInput && oppositeInput.checked) oppositeInput.checked = false;
        }

        document.getElementById('payload-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const prompt = document.getElementById('prompt').value;
            const maxLoops = document.getElementById('max_loops').value;
            const deterministic = document.getElementById('deterministic').checked ? "1" : "0";
            const creativeMode = document.getElementById('creative_mode').checked ? "1" : "0";
            const docInput = document.getElementById('document');
            const lens = document.querySelector('input[name="critic_lens"]:checked').value;
            
            let generator = getSelectedRole('generator');
            let validator = getSelectedRole('validator');
            if (!generator && availableModels.length > 0) {
                generator = availableModels[0];
                const genRadio = document.querySelector(`input[name="role_generator"][value="${generator}"]`);
                if (genRadio) genRadio.checked = true;
            }
            if (!validator && availableModels.length > 0) {
                if (availableModels.length === 1) validator = availableModels[0];
                else {
                    validator = availableModels[availableModels.length - 1];
                    if (validator === generator) validator = availableModels[0];
                }
                const valRadio = document.querySelector(`input[name="role_validator"][value="${validator}"]`);
                if (valRadio) valRadio.checked = true;
            }
            if (!generator || !validator) { alert("No LLM models found."); return; }
            saveConfig();

            const submitBtn = document.getElementById('submit-btn');
            const telemetryCard = document.getElementById('telemetry-card');
            const telemetryTerminal = document.getElementById('telemetry-terminal');
            const streamStatus = document.getElementById('stream-status');
            const finalDot = document.getElementById('final-dot');
            const finalContainer = document.getElementById('final-container');

            submitBtn.disabled = true;
            submitBtn.innerText = "PROCESSING...";
            telemetryCard.classList.remove('hidden');
            telemetryTerminal.innerHTML = '';
            finalContainer.classList.add('hidden');
            setDownloadButtonState(false);
            streamStatus.innerText = "ACTIVE";
            streamStatus.className = "text-[10px] font-mono font-bold uppercase text-amber-400 tracking-wider animate-pulse";
            finalDot.className = "h-2 w-2 rounded-full bg-amber-400 animate-ping";

            const formData = new FormData();
            formData.append('prompt', prompt);
            formData.append('max_loops', maxLoops);
            formData.append('deterministic', deterministic);
            formData.append('creative_mode', creativeMode);
            formData.append('critic_lens', lens);
            formData.append('generator_model', generator);
            formData.append('validator_model', validator);
            
            if (docInput.files.length > 0) {
                for (let i = 0; i < docInput.files.length; i++) {
                    formData.append('documents[]', docInput.files[i]);
                }
            }

            fetch('process.php', { method: 'POST', body: formData })
            .then(response => {
                if (!response.ok) throw new Error('Network Error');
                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                let receivedData = '';
                function pump() {
                    return reader.read().then(({ done, value }) => {
                        if (done) return;
                        receivedData += decoder.decode(value, { stream: true });
                        const events = receivedData.split('\n\n');
                        receivedData = events.pop();
                        events.forEach(eventString => {
                            if (!eventString.trim()) return;
                            const lines = eventString.split('\n');
                            let eventName = '';
                            let eventDataStr = '';
                            lines.forEach(line => {
                                if (line.startsWith('event: ')) eventName = line.substring(7);
                                else if (line.startsWith('data: ')) eventDataStr += line.substring(6);
                            });
                            if (eventName && eventDataStr) {
                                try { handleServerEvent(eventName, JSON.parse(eventDataStr)); } catch (e) {}
                            }
                        });
                        pump();
                    });
                }
                pump();
            })
            .catch(error => {
                renderErrorState("Network Error: " + error.message, telemetryTerminal);
                resetUI();
            });
        });

        function handleServerEvent(eventName, eventData) {
            const telemetryTerminal = document.getElementById('telemetry-terminal');
            const streamStatus = document.getElementById('stream-status');
            const finalDot = document.getElementById('final-dot');

            if (eventName === 'loop_update') {
                if (eventData.loop_id === 1) telemetryTerminal.innerHTML = "";
                const isFail = eventData.score < 70;
                const borderClass = isFail ? 'border-rose-900/40' : 'border-emerald-900/40';
                const titleClass = isFail ? 'text-rose-400' : 'text-emerald-400';
                let block = document.createElement('div');
                block.className = `bg-slate-950 border ${borderClass} rounded-lg p-4 space-y-3 mb-4 shadow-sm`;
                block.innerHTML = `
                    <div class="flex justify-between items-center border-b border-slate-800/50 pb-2"><span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Loop ${eventData.loop_id}</span><span class="text-[10px] font-mono font-bold ${titleClass}">SCORE: ${eventData.score}/100</span></div>
                    <div><p class="text-[10px] font-bold uppercase text-teal-500 mb-1">Generator Output</p><div class="text-xs text-slate-300 whitespace-pre-wrap leading-relaxed font-mono bg-black/20 p-3 rounded border border-slate-800/30">${eventData.generator_output}</div></div>
                    <div><p class="text-[10px] font-bold uppercase text-purple-500 mb-1">Critic Audit</p><div class="text-xs text-slate-400 whitespace-pre-wrap leading-relaxed font-mono">${eventData.critic_feedback}</div></div>
                `;
                telemetryTerminal.appendChild(block);
                telemetryTerminal.scrollTop = telemetryTerminal.scrollHeight;
            } else if (eventName === 'pipeline_complete') {
                activeResponseContent = eventData.final_content;
                const finalContainer = document.getElementById('final-container');
                const finalOutput = document.getElementById('final-output');
                finalContainer.classList.remove('hidden');
                finalOutput.innerText = eventData.final_content;
                document.getElementById('submit-btn').disabled = false;
                document.getElementById('submit-btn').innerText = "Execute Loop";
                updateSubmitButtonState();
                setDownloadButtonState(true);
                if (eventData.validated) {
                    streamStatus.innerText = "PASSED";
                    streamStatus.className = "text-[10px] font-mono font-bold uppercase text-emerald-400 tracking-wider";
                    finalDot.className = "h-2 w-2 rounded-full bg-emerald-500";
                } else {
                    streamStatus.innerText = "MAX LOOPS";
                    streamStatus.className = "text-[10px] font-mono font-bold uppercase text-rose-400 tracking-wider";
                    finalDot.className = "h-2 w-2 rounded-full bg-rose-500";
                }
            } else if (eventName === 'pipeline_error') {
                renderErrorState(eventData.message, telemetryTerminal);
                resetUI();
            }
        }

        function resetUI() {
            const streamStatus = document.getElementById('stream-status');
            const finalDot = document.getElementById('final-dot');
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            updateSubmitButtonState();
            setDownloadButtonState(false);
            streamStatus.innerText = "IDLE";
            streamStatus.className = "text-[10px] font-mono font-bold uppercase text-slate-500 tracking-wider";
            finalDot.className = "h-2 w-2 rounded-full bg-slate-600";
        }

        function renderErrorState(msg, telemetryTerminal) {
            let errDiv = document.createElement('div');
            errDiv.className = 'bg-rose-950/30 border border-rose-900/50 text-rose-400 p-4 rounded-lg font-mono text-xs';
            errDiv.innerText = `ERROR: ${msg}`;
            telemetryTerminal.appendChild(errDiv);
        }

        document.getElementById('download-btn').addEventListener('click', function() {
            if(!activeResponseContent) return;
            const blob = new Blob([activeResponseContent], { type: 'text/markdown;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            const dateStamp = new Date().toISOString().slice(0,10).replace(/-/g,"_");
            link.setAttribute("href", url);
            link.setAttribute("download", `sovereign_output_${dateStamp}.md`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });

        init();
    </script>
</body>
</html>
