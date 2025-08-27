document.getElementById("login-main").addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch("http://10.100.30.81:8000/login", {
    method: "POST",
    credentials: "include",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.status === "success") {
        window.location.href = data.redirect_url; 
      } else {
        console.error("Login failed:", data.message);
      }
    })
    .catch((err) => {
      console.error("ส่งไม่สำเร็จ:", err);
    });
});
