document.addEventListener("DOMContentLoaded", () => {
  const loginBtn = document.getElementById("login-btn");
  const registerLink = document.getElementById("register-link");
  const authTitle = document.getElementById("auth-title");
  const authContainer = document.getElementById("auth-container");
  const app = document.getElementById("app");
  const logoutBtn = document.getElementById("logout");
  const pageArea = document.getElementById("page-area");
  const contentTitle = document.querySelector('.content h1');

  let isLogin = true;

  registerLink.addEventListener("click", (e) => {
    e.preventDefault();
    if (isLogin) {
      authTitle.textContent = "Registro";
      loginBtn.textContent = "Registrar";
      registerLink.textContent = "Inicia sesión aquí";
      isLogin = false;
    } else {
      authTitle.textContent = "Iniciar Sesión";
      loginBtn.textContent = "Ingresar";
      registerLink.textContent = "Regístrate aquí";
      isLogin = true;
    }
  });

  loginBtn.addEventListener("click", async () => {
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!username || !password) {
      alert("Por favor llena todos los campos.");
      return;
    }

    const formData = new FormData();
    formData.append("usuario", username);
    formData.append("contrasena", password);

    const url = isLogin ? "login.php" : "registro.php";
    try {
      const response = await fetch(url, { method: "POST", body: formData });
      const result = await response.text();

      if (result.includes("success")) {
        authContainer.style.display = "none";
        app.style.display = "block";
        loadPage('home');
      } else {
        alert(isLogin ? "Credenciales incorrectas." : "Error al registrar usuario: " + result);
      }
    } catch (err) {
      alert("Error en la conexión con el servidor: " + err.message);
    }
  });

  logoutBtn.addEventListener("click", async (e) => {
    e.preventDefault();
    await fetch('logout.php', { method: 'POST' });
    app.style.display = 'none';
    authContainer.style.display = 'flex';
    document.getElementById("username").value = '';
    document.getElementById("password").value = '';
  });

  // simple client-side routing for pages listed in the menu
  document.querySelectorAll('nav a[data-page]').forEach(a => {
    a.addEventListener('click', (e) => {
      e.preventDefault();
      const page = a.getAttribute('data-page');
      loadPage(page);
    });
  });

  async function loadPage(page) {
    if (page === 'home') {
      contentTitle.textContent = 'Bienvenido a Rotecnax10';
      pageArea.innerHTML = '<p>Automatiza el sistema de alimentación de tu granja porcina con seguridad, eficiencia y control total.</p>';
      return;
    }
    try {
      const res = await fetch(page + '.php');
      const html = await res.text();
      contentTitle.textContent = aTitle(page);
      pageArea.innerHTML = html;
    } catch (e) {
      pageArea.innerHTML = '<p>Error cargando la página.</p>';
    }
  }

  function aTitle(page) {
    const map = {
      consumo: 'Consumo',
      notificaciones: 'Notificaciones',
      inventario: 'Inventario',
      solicitudes: 'Solicitudes',
      tipo: 'Tipo concentrado',
      bloquear: 'Bloquear dispensadores',
      tiempo: 'Tiempo de alimentación',
      regular: 'Regular consumo'
    };
    return map[page] || 'Rotecnax10';
  }
});
