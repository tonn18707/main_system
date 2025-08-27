function updateClock() {
  let now = new Date();
  let hours = String(now.getHours()).padStart(2, "0");
  let minutes = String(now.getMinutes()).padStart(2, "0");
  let seconds = String(now.getSeconds()).padStart(2, "0");
  document.getElementById(
    "realtimeClock"
  ).textContent = `${hours}:${minutes}:${seconds}`;
}

// เรียกฟังก์ชันทุก 1 วินาที
setInterval(updateClock, 1000);
updateClock(); // เรียกครั้งแรกทันที

document.addEventListener("DOMContentLoaded", function () {
  let weekdayLabel = document.getElementById("weekdayLabel");
  let dateChange = document.getElementById("datepack");

  let days = [
    "วันอาทิตย์",
    "วันจันทร์",
    "วันอังคาร",
    "วันพุธ",
    "วันพฤหัสบดี",
    "วันศุกร์",
    "วันเสาร์",
  ];

  function formatDateToThaiStyle(date) {
    const day = String(date.getDate()).padStart(2, "0");
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const year = String(date.getFullYear()).slice(-2);
    return `${day}/${month}/${year}`;
  }

  function updateDayLabel(date) {
    let dayName = days[date.getDay()];
    weekdayLabel.textContent = dayName;
    if (dateChange) {
      dateChange.textContent = formatDateToThaiStyle(date);
    }
  }

  // ✅ ใช้วันที่วันนี้โดยตรง
  let today = new Date();
  updateDayLabel(today);
});
