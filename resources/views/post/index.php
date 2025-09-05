<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <nav>
  <ul>
    <li><a href="/posts">posts</a></li>
    <li><a href="/watch">watch</a></li>
  </ul>
</nav>
  this is index page
  <div>
    store
    <div>
      <form action="/posts" method="post">
        <input type="text" placeholder="value" name="title">
        <input type="submit">
      </form>
    </div>
    <div>
      <?php
      if (isset($_SESSION['message'])) {
        echo $_SESSION['message'];
      }

      ?>
    </div>
    <button id="openPostModal">Добавить пост</button>

    <div id="postModal" class="modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="postModalTitle">
      <div class="modal-backdrop" data-close></div>
      <div class="modal-dialog" role="document">
        <h2 id="postModalTitle">Новый пост</h2>
        <form id="postForm">
          <input type="text" name="title" placeholder="Заголовок" required>
          <button type="submit">Сохранить</button>
          <button type="button" data-close>Отмена</button>
        </form>
      </div>
    </div>

    <style>
      .modal {
        position: fixed;
        inset: 0;
        display: none
      }

      .modal.show {
        display: block
      }

      .modal-backdrop {
        position: absolute;
        inset: 0;
        opacity: .5;
        background: #000
      }

      .modal-dialog {
        position: relative;
        margin: 10vh auto 0;
        max-width: 520px;
        background: #fff;
        padding: 16px;
        border-radius: 12px
      }

      body.modal-open {
        overflow: hidden
      }
    </style>
    <script>
      const modal = document.getElementById('postModal');
      const openBtn = document.getElementById('openPostModal');
      const postForm = document.getElementById('postForm');
      let lastFocus = null;

      function openModal() {
        lastFocus = document.activeElement;
        modal.classList.add('show');
        document.body.classList.add('modal-open');
        modal.setAttribute('aria-hidden', 'false');
        // Фокус внутрь модалки
        const firstInput = modal.querySelector('input, button, [tabindex]:not([tabindex="-1"])');
        firstInput && firstInput.focus();
        // Esc
        document.addEventListener('keydown', onEsc);
        // Trap focus
        document.addEventListener('focus', trapFocus, true);
      }

      function closeModal() {
        modal.classList.remove('show');
        document.body.classList.remove('modal-open');
        modal.setAttribute('aria-hidden', 'true');
        document.removeEventListener('keydown', onEsc);
        document.removeEventListener('focus', trapFocus, true);
        lastFocus && lastFocus.focus();
      }

      function onEsc(e) {
        if (e.key === 'Escape') closeModal();
      }

      function trapFocus(e) {
        if (!modal.classList.contains('show')) return;
        if (!modal.contains(e.target)) {
          e.stopPropagation();
          // вернуть фокус внутрь
          modal.querySelector('input, button, [tabindex]:not([tabindex="-1"])')?.focus();
        }
      }

      openBtn.addEventListener('click', openModal);
      modal.addEventListener('click', e => {
        if (e.target.closest('[data-close]')) closeModal();
      });

      postForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(postForm);
        try {
          const resp = await fetch('/posts', {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            } // если хочешь отличать AJAX на бэке
          });
          if (!resp.ok) throw new Error('HTTP ' + resp.status);
          // Например, ожидать JSON с результатом
          // const data = await resp.json();
          closeModal();
          // Обнови список постов без перезагрузки
          // reloadPosts();
          alert('Пост создан');
        } catch (err) {
          alert('Ошибка при сохранении');
        }
      });
    </script>

  </div>
</body>

</html>