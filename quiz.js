function loadQuiz(topic) {
    const quizContainer = document.getElementById("quizContainer");
    const quizArea = document.getElementById("quizArea");
    document.getElementById("result").innerHTML = "";

    if (topic === "") {
        quizContainer.style.display = "none";
        return;
    }

    quizContainer.style.display = "block"; // Show the box

    if (topic === "html") {
        quizArea.innerHTML = `
        <p><strong>1. What does HTML stand for?</strong></p>
        <input type="radio" name="q1" value="1"> Hyper Text Markup Language<br>
        <input type="radio" name="q1" value="0"> High Text Machine Language<br><br>

        <p><strong>2. Which tag creates a webpage?</strong></p>
        <input type="radio" name="q2" value="1"> &lt;html&gt;<br>
        <input type="radio" name="q2" value="0"> &lt;page&gt;<br><br>

        <p><strong>3. Which tag is used for paragraphs?</strong></p>
        <input type="radio" name="q3" value="1"> &lt;p&gt;<br>
        <input type="radio" name="q3" value="0"> &lt;para&gt;<br><br>

        <p><strong>4. Which tag displays the largest heading?</strong></p>
        <input type="radio" name="q4" value="1"> &lt;h1&gt;<br>
        <input type="radio" name="q4" value="0"> &lt;h6&gt;<br><br>

        <p><strong>5. HTML files use which extension?</strong></p>
        <input type="radio" name="q5" value="1"> .html<br>
        <input type="radio" name="q5" value="0"> .txt<br><br>

        <p><strong>6. Which tag is used to create links?</strong></p>
        <input type="radio" name="q6" value="1"> &lt;a&gt;<br>
        <input type="radio" name="q6" value="0"> &lt;link&gt;<br><br>

        <p><strong>7. Which tag inserts an image?</strong></p>
        <input type="radio" name="q7" value="1"> &lt;img&gt;<br>
        <input type="radio" name="q7" value="0"> &lt;image&gt;<br><br>

        <p><strong>8. Which attribute specifies image URL?</strong></p>
        <input type="radio" name="q8" value="1"> src<br>
        <input type="radio" name="q8" value="0"> href<br><br>

        <p><strong>9. Which tag creates a line break?</strong></p>
        <input type="radio" name="q9" value="1"> &lt;br&gt;<br>
        <input type="radio" name="q9" value="0"> &lt;lb&gt;<br><br>

        <p><strong>10. Which tag creates unordered list?</strong></p>
        <input type="radio" name="q10" value="1"> &lt;ul&gt;<br>
        <input type="radio" name="q10" value="0"> &lt;ol&gt;<br>
        `;
    }
}

function checkScore() {
    let score = 0;
    const totalQuestions = 10;
    const form = document.getElementById("quizForm");
    
    // Loop through questions to calculate score
    for(let i = 1; i <= totalQuestions; i++) {
        const answer = form.elements["q" + i];
        if(answer) {
            for(let j = 0; j < answer.length; j++) {
                if(answer[j].checked && answer[j].value == "1") {
                    score++;
                }
            }
        }
    }

    document.getElementById("result").innerHTML = "Score: " + score + " / " + totalQuestions;

    // Send to PHP to save in database
    fetch("save_quiz.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
            score: score,
            total: totalQuestions
        })
    }).then(response => response.text())
      .then(data => console.log("Success:", data));
}