
let arreglo = ["", "", "", "", ""];
let draggedElement = null;

// ---- Mouse ----
function allowDrop(ev) {
    ev.preventDefault();
}

function drag(ev) {
    draggedElement = ev.target;
    ev.dataTransfer.setData("text", ev.target.id);
}

function drop(ev) {
    ev.preventDefault();
    let data = draggedElement ? draggedElement.id : ev.dataTransfer.getData("text");
    if (arreglo[parseInt(ev.target.id)] == "") {
        arreglo[parseInt(ev.target.id)] = data;
        ev.target.appendChild(document.getElementById(data));
    }
    checkWin();
}

// ---- Touch ----
let touchOffsetX, touchOffsetY;

function touchStart(ev) {
    draggedElement = ev.target;
    touchOffsetX = ev.touches[0].clientX - draggedElement.getBoundingClientRect().left;
    touchOffsetY = ev.touches[0].clientY - draggedElement.getBoundingClientRect().top;
}

function touchMove(ev) {
    ev.preventDefault();
    if (draggedElement) {
        draggedElement.style.position = 'absolute';
        draggedElement.style.left = ev.touches[0].clientX - touchOffsetX + 'px';
        draggedElement.style.top = ev.touches[0].clientY - touchOffsetY + 'px';
    }
}

function touchEnd(ev) {
    if (!draggedElement) return;

    // reset visual
    draggedElement.style.position = '';
    draggedElement.style.left = '';
    draggedElement.style.top = '';

    let dropTarget = document.elementFromPoint(
        ev.changedTouches[0].clientX,
        ev.changedTouches[0].clientY
    );

    if (dropTarget && dropTarget.classList.contains("droppable")) {
        if (arreglo[parseInt(dropTarget.id)] == "") {
            arreglo[parseInt(dropTarget.id)] = draggedElement.id;
            dropTarget.appendChild(draggedElement);
        }
        checkWin();
    }

    draggedElement = null;
}

// ---- Comprobar ----
function checkWin() {
    if (arreglo.every(a => a !== "")) {
        if (arreglo[0] == "e" && arreglo[1] == "a" && arreglo[2] == "d" && arreglo[3] == "c" && arreglo[4] == "b") {
            document.querySelector("h2").innerText = "¡ERES UN GENIO!";
        } else {
            document.querySelector("h2").innerText = "Ups... Inténtalo de nuevo";
        }
    }
}

// ---- Eventos ----
document.querySelectorAll(".caja").forEach(element => {
    // Mouse
    element.addEventListener("dragstart", drag);
    // Touch
    element.addEventListener("touchstart", touchStart);
    element.addEventListener("touchmove", touchMove);
    element.addEventListener("touchend", touchEnd);
});

document.querySelectorAll(".droppable").forEach(element => {
    element.addEventListener("drop", drop);
    element.addEventListener("dragover", allowDrop);
});