
document.getElementById('menu')?.addEventListener(
    'click',
    () => {
        document.getElementById('links').classList.toggle('open');
    }
);

document.querySelectorAll('form[data-confirm]').forEach(
    f => {
        f.addEventListener(
            'submit',
            e => {
                if (!confirm(f.dataset.confirm)) {
                    e.preventDefault();
                }
            }
        );
    }
);

const g = document.getElementById('gambar');

g?.addEventListener(
    'change',
    () => {
        if (g.files[0]) {
            document.getElementById('preview').src =
                URL.createObjectURL(g.files[0]);
        }
    }
);
