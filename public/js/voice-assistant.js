(() => {
    const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    let activeRecognition = null;

    const normalize = (value) => value
        .toLocaleLowerCase()
        .replace(/[\s\p{P}\p{S}]+/gu, '');

    const updateStatus = (element, message, isError = false) => {
        if (!element) return;
        element.textContent = message;
        element.classList.toggle('text-red-600', isError);
        element.classList.toggle('text-gray-600', !isError);
    };

    document.querySelectorAll('[data-voice-select]').forEach((button) => {
        button.addEventListener('click', () => {
            const select = document.getElementById(button.dataset.voiceSelect);
            const status = document.getElementById(button.dataset.voiceStatus);

            if (!Recognition) {
                updateStatus(status, 'Voice input is not supported in this browser. Use Chrome or Edge, or select an option manually.', true);
                return;
            }

            if (activeRecognition) {
                activeRecognition.stop();
                return;
            }

            const recognition = new Recognition();
            const language = document.getElementById('voice-language');
            recognition.lang = language ? language.value : 'ur-PK';
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.maxAlternatives = 3;
            activeRecognition = recognition;
            button.disabled = true;
            updateStatus(status, 'Listening... بولیں');

            recognition.onresult = (event) => {
                const alternatives = Array.from(event.results[0]).map((result) => normalize(result.transcript));
                const options = Array.from(select.options).filter((option) => option.value);
                const match = options.find((option) => {
                    const aliases = (option.dataset.voiceAliases || '').split('|').map(normalize).filter(Boolean);
                    return aliases.some((alias) => alternatives.some((transcript) => {
                        const containsAlias = transcript.length >= 3 && transcript.includes(alias);
                        const matchesPartialTranscript = alias.length >= 3 && transcript.length >= 3 && alias.includes(transcript);
                        return containsAlias || matchesPartialTranscript;
                    }));
                });

                if (match) {
                    select.value = match.value;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    updateStatus(status, `Selected: ${match.textContent.trim()}`);
                } else {
                    updateStatus(status, `Heard: ${event.results[0][0].transcript}. No matching option; please try again or choose manually.`, true);
                }
            };

            recognition.onerror = (event) => {
                const messages = {
                    'not-allowed': 'Microphone permission was denied. Allow microphone access in your browser settings.',
                    'no-speech': 'No speech detected. Please try again.',
                    'network': 'Speech recognition needs an internet connection. Please try again online.',
                };
                updateStatus(status, messages[event.error] || `Voice input error: ${event.error}. You can choose an option manually.`, true);
            };

            recognition.onend = () => {
                button.disabled = false;
                if (activeRecognition === recognition) activeRecognition = null;
            };

            try {
                recognition.start();
            } catch (error) {
                button.disabled = false;
                activeRecognition = null;
                updateStatus(status, 'Could not start voice input. Please try again or choose an option manually.', true);
            }
        });
    });

    document.querySelectorAll('[data-speak-text]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!('speechSynthesis' in window)) {
                const status = document.getElementById(button.dataset.speakStatus);
                updateStatus(status, 'Spoken playback is not supported in this browser.', true);
                return;
            }

            window.speechSynthesis.cancel();
            const utterance = new SpeechSynthesisUtterance(button.dataset.speakText);
            utterance.lang = button.dataset.speakLanguage || 'en-US';
            window.speechSynthesis.speak(utterance);
        });
    });

    document.querySelectorAll('[data-stop-speaking]').forEach((button) => {
        button.addEventListener('click', () => window.speechSynthesis?.cancel());
    });
})();
