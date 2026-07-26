document.addEventListener('DOMContentLoaded', () => {
    const generateBtn = document.getElementById('generateBtn');
    const topicInput = document.getElementById('topicInput');
    const outputDiv = document.getElementById('flashcard-output');
    const loading = document.getElementById('loading');
    
    const generateMoreBtn = document.getElementById('generateMoreBtn');
    const moreContainer = document.getElementById('more-container');

    // !!! PASTE YOUR REAL AIzaSy... GEMINI API KEY HERE !!!
    const API_KEY = 'AQ.Ab8RN6LCDVBz593IYbSB2NLpIPWgs4MwAmAu1J25GNH37e9ZIg'; 
    const API_URL = `https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent?key=${API_KEY}`;

    let currentTopic = "";
    let generationCount = 0;

    // 1. Enter key functionality
    if (generateBtn) {
        generateBtn.addEventListener('click', () => handleGeneration(false));
    }
    
    if (topicInput) {
        topicInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault(); 
                handleGeneration(false);
            }
        });
    }

    if (generateMoreBtn) {
        generateMoreBtn.addEventListener('click', () => handleGeneration(true));
    }

    async function handleGeneration(isAppending) {
        const topic = topicInput.value.trim();
        
        // NEW: Get the difficulty level from the dropdown we added to the HTML
        const difficultySelect = document.getElementById('difficultyInput');
        const difficulty = difficultySelect ? difficultySelect.value : 'Intermediate'; 
        
        if (!topic && !isAppending) return alert("Please enter a topic.");

        if (!isAppending) {
            outputDiv.innerHTML = ''; 
            currentTopic = topic;
            generationCount = 1;
            moreContainer.style.display = 'none';

         // Save to history silently in the background (with debug alert)
          // Save to history silently in the background
            fetch('save_history.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `topic=${encodeURIComponent(topic)}&difficulty=${encodeURIComponent(difficulty)}`
            }).catch(err => console.error("History save failed:", err));

        } else {
            generationCount++;
        }

        loading.style.display = 'flex';

        try {
            // NEW: Prompt updated to ask for specific difficulty and NO images
            const promptText = `You are a study assistant. Generate 6 flashcards about: ${currentTopic}. 
            The target audience is at a ${difficulty} level. Tailor the complexity of the questions and answers to this level.
            This is request batch number ${generationCount}. Provide NEW questions not provided yet. 
            Return strictly as a JSON array: [{"front": "question goes here", "back": "answer goes here"}]`;

            const response = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    contents: [{
                        parts: [{ text: promptText }]
                    }]
                })
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.error.message || "API request failed");
            }

            const data = await response.json();
            let rawText = data.candidates[0].content.parts[0].text;
            
            // Robust JSON Extraction
            const jsonMatch = rawText.match(/\[[\s\S]*\]/);
            if (!jsonMatch) throw new Error("AI did not return a valid JSON array.");
            
            const flashcards = JSON.parse(jsonMatch[0]);
            
            flashcards.forEach(card => {
                const searchUrl = `https://www.google.com/search?q=${encodeURIComponent(currentTopic + ' ' + card.front)}`;
                
                // NEW: HTML structure simplified to center text and remove the image tag
                outputDiv.innerHTML += `
                    <div class="flashcard" onclick="this.classList.toggle('flipped')">
                        <div class="flashcard-inner">
                            <div class="flashcard-front" style="padding: 2rem; justify-content: center; align-items: center; display: flex; flex-direction: column;">
                                <span class="card-badge badge-front" style="margin-bottom: 1rem;"><i class="fa-regular fa-circle-question"></i> ${difficulty.toUpperCase()}</span>
                                <p class="card-text">${card.front}</p>
                                <span class="flip-hint" style="margin-top: 1rem;"><i class="fa-solid fa-rotate"></i> Hover or Tap to flip</span>
                            </div>
                            <div class="flashcard-back">
                                <span class="card-badge badge-back"><i class="fa-solid fa-check"></i> ANSWER</span>
                                <p class="card-text">${card.back}</p>
                                
                                <a href="${searchUrl}" target="_blank" class="know-more-btn" onclick="event.stopPropagation();">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Know More
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });

            moreContainer.style.display = 'block';

        } catch (error) {
            console.error("Error generating flashcards:", error);
            if (!isAppending) {
                outputDiv.innerHTML = `<p class="error-msg" style="color:red; text-align:center; background: #fee2e2; padding: 1rem; border-radius: 8px; border: 1px solid #ef4444;"><i class="fa-solid fa-triangle-exclamation"></i> Error: ${error.message}</p>`;
            } else {
                alert("Could not load more cards. Please try again.");
            }
        } finally {
            loading.style.display = 'none';
        }
    }
});