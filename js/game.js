// Flip a card
// Called when a card is clicked (onclick="flipCard(this)" in HTML)
// Adding the CSS class .flipped swaps the image shown (handled by CSS)
function flipCard(card) {
  card.classList.toggle('flipped');
}

// Timer
// Counts the seconds since the page loaded and shows them on screen
var seconds = 0;

setInterval(function () {
  seconds = seconds + 1;
  document.getElementById('timer').textContent = seconds + 's';
}, 1000);
