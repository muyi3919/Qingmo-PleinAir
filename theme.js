(() => {
  const form = document.querySelector('#commentFormBox #commentForm');
  if (!form || form.querySelector('.air-fields')) return;
  const fields = ['author_name', 'author_email', 'author_url', 'content'].map(name => form.elements.namedItem(name));
  if (!fields.every(el => el && el.previousElementSibling)) return;
  const labels = Array.from(form.querySelectorAll(':scope > label'));
  const submit = form.querySelector('input[type=submit]');
  if (labels.length !== 4 || !submit) return;

  const group = name => {
    const div = document.createElement('div');
    div.className = name;
    return div;
  };
  const row = group('air-fields');
  form.insertBefore(row, labels[0]);
  fields.forEach((field, i) => {
    if (!field.id) field.id = 'air-' + field.name;
    labels[i].htmlFor = field.id;
    if (i === 3) return;
    const box = group('air-field');
    box.append(labels[i], field);
    row.append(box);
    field.autocomplete = ['nickname', 'email', 'url'][i];
    field.placeholder = ['怎么称呼你', 'name@example.com', 'https://'][i];
  });
  const note = document.createElement('small');
  note.id = 'air-privacy';
  note.textContent = '邮箱仅用于接收通知，不会公开展示。';
  fields[1].setAttribute('aria-describedby', note.id);
  labels[1].textContent = '邮箱 *';
  labels[2].textContent = '个人主页（选填）';
  fields[1].after(note);

  const tools = group('air-tools');
  labels[3].before(tools);
  tools.append(labels[3]);
  const toggle = form.querySelector('#emotionToggle');
  if (toggle) tools.append(toggle);
  const actions = group('air-actions');
  submit.before(actions);
  actions.append(submit);
  const cancel = form.querySelector('#commentCancelReply');
  if (cancel) actions.append(cancel);
})();

