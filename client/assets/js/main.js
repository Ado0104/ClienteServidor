/**
 * JavaScript - CLIENTE
 *
 * Código ejecutado en el navegador del CLIENTE para UX:
 * - Diálogo modal nativo de confirmación para eliminaciones
 * - Reglas dinámicas de UX (cálculo de monto en pagos, toggle miembro en casilleros)
 * - Validación no intrusiva previa al envío al SERVIDOR
 */

document.addEventListener('DOMContentLoaded', () => {
  initGymClientInteractions(document);
});

/**
 * Inicializa interacciones de cliente sobre un contenedor raíz.
 *
 * @param {ParentNode} root Contenedor DOM donde enlazar manejadores
 */
function initGymClientInteractions(root) {
  // 1. Auto-completar monto en pagos
  const membershipTypeSelect = root.querySelector('#membership_type_id');
  const amountInput = root.querySelector('#amount');
  if (membershipTypeSelect && amountInput) {
    membershipTypeSelect.addEventListener('change', function () {
      const selectedOption = this.options[this.selectedIndex];
      const price = selectedOption ? selectedOption.getAttribute('data-price') : null;
      if (price && !amountInput.value) {
        amountInput.value = parseFloat(price).toFixed(2);
      }
    });
  }

  // 2. Casilleros: resaltar campo de miembro cuando estado = occupied
  const lockerStatus = root.querySelector('#locker_status');
  const lockerMemberGroup = root.querySelector('#locker-member-group');
  const lockerMemberSelect = root.querySelector('#member_id');
  if (lockerStatus && lockerMemberGroup && lockerMemberSelect) {
    const syncLockerMemberState = () => {
      const occupied = lockerStatus.value === 'occupied';
      lockerMemberSelect.required = occupied;
      lockerMemberGroup.style.opacity = occupied ? '1' : '0.72';
    };
    lockerStatus.addEventListener('change', syncLockerMemberState);
    syncLockerMemberState();
  }

  // 3. Auto-ocultar alertas tras 6 segundos
  root.querySelectorAll('.alert').forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = '0';
      setTimeout(() => {
        alert.remove();
      }, 400);
    }, 6000);
  });

  // 4. Validación UX en formularios antes de enviar al SERVIDOR
  root.querySelectorAll('form[data-validate="true"]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const firstInvalid = form.querySelector(':invalid');
      if (firstInvalid) {
        e.preventDefault();
        firstInvalid.focus();
      }
    });
  });

  // 5. Confirmación accesible con <dialog> nativo para eliminaciones
  const confirmDialog = document.getElementById('confirm-delete-dialog');
  const confirmMessage = document.getElementById('confirm-delete-message');
  if (confirmDialog && typeof confirmDialog.showModal === 'function') {
    let pendingTarget = null;

    if (!confirmDialog.dataset.bound) {
      confirmDialog.dataset.bound = '1';
      confirmDialog.addEventListener('close', () => {
        const result = confirmDialog.returnValue;
        confirmDialog.returnValue = '';
        if (result === 'confirm' && pendingTarget) {
          const target = pendingTarget;
          pendingTarget = null;
          if (target.tagName === 'FORM') {
            target.dataset.confirmed = '1';
            target.requestSubmit();
          } else if (target.href) {
            window.location.href = target.href;
          }
        } else {
          pendingTarget = null;
        }
      });
    }

    root.querySelectorAll('.js-confirm-delete').forEach((el) => {
      if (el.dataset.dialogBound) {
        return;
      }
      el.dataset.dialogBound = '1';
      const eventName = el.tagName === 'FORM' ? 'submit' : 'click';
      el.addEventListener(eventName, (e) => {
        if (el.dataset.confirmed === '1') {
          return;
        }
        e.preventDefault();
        pendingTarget = el;
        if (confirmMessage) {
          confirmMessage.textContent =
            el.getAttribute('data-confirm-message') ||
            'Esta acción eliminará el registro de forma permanente.';
        }
        confirmDialog.showModal();
      });
    });
  }
}

window.initGymClientInteractions = initGymClientInteractions;
