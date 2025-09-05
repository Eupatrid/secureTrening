document.addEventListener("DOMContentLoaded", () => {
  const form    = document.getElementById("personForm");
  const btn     = document.getElementById("adBtn");
  const info    = document.getElementById("info");
  const nameEl  = document.getElementById("name");
  const ageEl   = document.getElementById("age");
  const sexEl   = document.getElementById("sex");
  const select  = document.getElementById("personName"); // выпадающий список имён

  // Функция: перезагрузить список имён без перезагрузки страницы
  async function refreshNames() {
    if (!select) return;
    try {
      const res = await fetch("/api/names", { headers: { "Accept": "application/json" } });
      if (!res.ok) throw new Error("HTTP " + res.status);
      const names = await res.json(); // ожидается массив строк: ["Иван","Мария",...]
      const current = select.value;   // запомним текущий выбор
      // Перерисуем список
      select.innerHTML = '<option value="">-- выберите --</option>' +
        names.map(n => `<option value="${n}">${n}</option>`).join("");
      // Постараемся вернуть прежний выбор, если он остался
      if (current && [...select.options].some(o => o.value === current)) {
        select.value = current;
      }
    } catch (e) {
      console.error(e);
      // мягкая деградация: оставим как есть
    }
  }

  // (опционально) подгрузить список имен при загрузке страницы
  refreshNames();

  if (!btn) return;
  btn.addEventListener("click", async () => {
    const name = (nameEl.value || "").trim();
    const age  = (ageEl.value  || "").trim();
    const sex  = (sexEl.value  || "").trim();

    if (!name) return (info.textContent = "укажите имя");
    if (!age)  return (info.textContent = "укажите возраст");
    if (!sex)  return (info.textContent = "укажите пол");

    info.textContent = "⏳ отправляю…";

    try {
      const fd = new FormData();
      fd.append("name", name);
      fd.append("age",  age);
      fd.append("sex",  sex);

      const res = await fetch("/watch/insert", {
        method: "POST",
        body: fd,
        headers: { "Accept": "application/json" },
        credentials: "same-origin"
      });

      const text = await res.text();
      if (!res.ok) {
        info.innerHTML = `⚠ Ошибка ${res.status}<pre style="white-space:pre-wrap">${text}</pre>`;
        return;
      }

      // попробуем получить данные ответа (если это JSON)
      let data = null;
      try { data = text ? JSON.parse(text) : null; } catch {}

      // очистим поля
      form.reset();
      info.textContent = "✅ Сохранено";

      // Обновим выпадающий список:
      // 1) если сервер вернул имя новой записи — просто добавим опцию (быстро)
      if (data && data.name && select) {
        // не дублируем, если уже есть
        if (![...select.options].some(o => o.value === data.name)) {
          const opt = document.createElement("option");
          opt.value = data.name;
          opt.textContent = data.name;
          select.appendChild(opt);
        }
        // можно сразу выбрать добавленное
      } else {
        // 2) иначе — полностью перезагрузим список с сервера
        await refreshNames();
      }
    } catch (e) {
      console.error(e);
      info.textContent = "⚠ Ошибка сети";
    }
  });
});
