// Handles the quiz on any lesson page.
// Each answer button needs:
//   data-correct="true" or "false"
//   data-feedback="the message to show"
// The page needs an element with id="feedback".

const feedback = document.getElementById("feedback");

document.querySelectorAll(".option").forEach(function (button) {
  button.addEventListener("click", function () {
    const isCorrect = button.dataset.correct === "true";
    feedback.textContent = button.dataset.feedback;
    feedback.classList.remove("correct", "wrong");
    feedback.classList.add(isCorrect ? "correct" : "wrong");
  });
});