document.addEventListener("DOMContentLoaded", () => {
  const btn = document.getElementById("loadBtn");
  const select = document.getElementById("personName");
  const card = document.getElementById("personCard");

  if (!btn || !select || !card) return;

  // 1) Подтянуть список имён
  (async function loadNames() {
    try {
      const res = await fetch("/api/names", {
        headers: { Accept: "application/json" },
      });
      if (!res.ok) throw new Error("HTTP " + res.status);
      const names = await res.json(); // ожидаем массив строк: ["Иван","Мария",...]
      select.innerHTML =
        '<option value="">-- выберите --</option>' +
        names.map((n) => `<option value="${n}">${n}</option>`).join("");
    } catch (e) {
      console.error(e);
      select.innerHTML = '<option value="">(ошибка загрузки имён)</option>';
    }
  })();

  // 2) Показать выбранного человека
  btn.addEventListener("click", async () => {
    const name = select.value.trim();
    if (!name) {
      card.innerHTML = "⚠ Выберите имя!";
      return;
    }
    card.innerHTML = "⏳ Загружаю...";

    try {
      const res = await fetch("/api/person?name=" + encodeURIComponent(name), {
        headers: { Accept: "application/json" },
      });

      if (res.status === 404) {
        card.innerHTML = "❌ Человек не найден";
        return;
      }
      if (!res.ok) {
        card.innerHTML = `⚠ Ошибка: ${res.status}`;
        return;
      }

      const data = await res.json();
      card.innerHTML = `
        <div><b>ID:</b> ${data.id}</div>
        <div><b>Имя:</b> ${data.name}</div>
        <div><b>Возраст:</b> ${data.age}</div>
        <div><b>Пол:</b> ${data.sex}</div>
      `;
    } catch (err) {
      console.error(err);
      card.innerHTML = "⚠ Ошибка сети";
    }
  });
});
