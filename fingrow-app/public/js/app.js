// Quiz on lesson pages
document.querySelectorAll(".option").forEach(function (button) {
  button.addEventListener("click", function () {
    const feedback = document.getElementById("feedback");
    const correct = button.dataset.correct === "true";
    feedback.textContent = button.dataset.feedback;
    feedback.className = "fw-bold mb-0 " + (correct ? "text-success" : "text-danger");
  });
});

// Calculator on the home page
const calc = document.getElementById("calc");
if (calc) {
  calc.addEventListener("submit", function (event) {
    event.preventDefault();
    const value = (id) => Number(document.getElementById(id).value);
    const months = value("years") * 12;
    // Monthly rate that compounds to the yearly return
    const r = Math.pow(1 + value("rate") / 100, 1 / 12) - 1;
    const growth = Math.pow(1 + r, months);
    const saved = r === 0 ? value("monthly") * months : value("monthly") * (growth - 1) / r;
    const total = value("principal") * growth + saved;
    document.getElementById("result").textContent =
      "Projected value: " + total.toLocaleString("en-US", { maximumFractionDigits: 0 }) + " EGP";
  });
}
