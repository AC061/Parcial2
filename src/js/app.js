const API = "src/Controllers/UsuarioController.php";

const formInscripcion = document.getElementById("formInscripcion");
const btnLimpiar = document.getElementById("btnLimpiar");

async function enviarAccion(formData) {
  const respuesta = await fetch(API, { method: "POST", body: formData });
  if (!respuesta.ok) {
    throw new Error("La respuesta del servidor no fue correcta (HTTP " + respuesta.status + ").");
  }
  return await respuesta.json();
}

function mostrarErrores(json) {
  const lista = (json.errors || []).map((e) => `<li>${e}</li>`).join("");
  Swal.fire({
    icon: "error",
    title: json.message || "Ocurrio un error",
    html: lista ? `<ul class="text-start">${lista}</ul>` : undefined,
  });
}

function validarCliente() {
  const errores = [];
  const identidad = formInscripcion.identidad.value.trim();
  const nombre = formInscripcion.nombre.value.trim();
  const apellido = formInscripcion.apellido.value.trim();
  const edad = parseInt(formInscripcion.edad.value, 10);
  const sexo = formInscripcion.querySelector('input[name="sexo"]:checked');
  const pais = formInscripcion.id_pais_residencia.value;
  const nacionalidad = formInscripcion.id_nacionalidad.value;
  const email = formInscripcion.email.value.trim();
  const telefono = formInscripcion.telefono.value.trim();
  const observaciones = formInscripcion.observaciones.value.trim();
  const areas = formInscripcion.querySelectorAll('input[name="areas[]"]:checked');

  if (identidad === "") errores.push("La identidad es obligatoria.");
  if (nombre === "") errores.push("El nombre es obligatorio.");
  if (apellido === "") errores.push("El apellido es obligatorio.");
  if (isNaN(edad) || edad < 1 || edad > 120) errores.push("La edad debe estar entre 1 y 120.");
  if (!sexo) errores.push("Selecciona el sexo.");
  if (pais === "") errores.push("Selecciona el pais de residencia.");
  if (nacionalidad === "") errores.push("Selecciona la nacionalidad.");
  if (email === "") errores.push("El correo es obligatorio.");
  if (telefono === "" || !/^[0-9]{8,15}$/.test(telefono.replace(/\D/g, ""))) {
    errores.push("El celular debe tener entre 8 y 15 digitos.");
  }
  if (observaciones === "") errores.push("Las observaciones son obligatorias.");
  if (areas.length === 0) errores.push("Selecciona al menos un tema tecnologico.");

  return errores;
}

async function guardarInscripcion(evento) {
  evento.preventDefault();

  const errores = validarCliente();
  if (errores.length > 0) {
    mostrarErrores({ message: "Datos invalidos. Revisa el formulario.", errors: errores });
    return;
  }

  const formData = new FormData(formInscripcion);
  formData.set("Accion", "Guardar");

  try {
    const json = await enviarAccion(formData);
    if (json.success) {
      Swal.fire({
        icon: "success",
        title: json.message,
        text: "Puedes revisar el reporte para verificar la integridad de los datos.",
        timer: 2200,
        showConfirmButton: false,
      });
      formInscripcion.reset();
    } else {
      mostrarErrores(json);
    }
  } catch (error) {
    Swal.fire({ icon: "error", title: "Error de red", text: error.message });
  }
}

function limpiarFormulario() {
  formInscripcion.reset();
}

formInscripcion.addEventListener("submit", guardarInscripcion);
btnLimpiar.addEventListener("click", limpiarFormulario);
