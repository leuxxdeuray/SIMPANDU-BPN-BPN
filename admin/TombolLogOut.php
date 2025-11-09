<!-- TombolLogOut.php -->
<style>
  #logout-button {
    position: fixed;
    bottom: 20px;
    left: 20px;
    background-color: #003E69;
    color: white;
    padding: 10px 20px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    z-index: 1000;
  }

  #overlay-logout {
    position: fixed;
    top: 0;
    left: -100vw;
    width: 100vw;
    height: 100vh;
    background-color: #003E69;
    z-index: 999;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #FFE200;
    font-size: 30px;
    font-weight: bold;
    letter-spacing: 2px;
    transition: left 1s ease-in-out;
  }

  /* Slide animation active */
  #overlay-logout.slide-active {
    left: 0;
  }
</style>

<!-- Tombol Logout -->
<button id="logout-button" onclick="confirmLogout()">Logout</button>

<!-- Overlay Slide -->
<div id="overlay-logout">LOGGING OUT...</div>

<script>
  function confirmLogout() {
    if (confirm("Yakin ingin logout?")) {
      const overlay = document.getElementById('overlay-logout');
      overlay.classList.add('slide-active');

      setTimeout(() => {
        window.location.href = "../index.php";
      }, 1500); // Delay sesuai durasi animasi
    }
  }
</script>
