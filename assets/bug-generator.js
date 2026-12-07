const generateButton = document.querySelector('.generate-button');
const shareButton = document.querySelector('.share-button');
const result = document.querySelector('.bug-result');
const errorMessage = document.querySelector('.bug-error');

function wrapText(context, text, maxWidth) {
    const lines = [];
    let line = '';

    for (const word of text.split(/\s+/)) {
        const candidate = line ? `${line} ${word}` : word;
        if (line && context.measureText(candidate).width > maxWidth) {
            lines.push(line);
            line = word;
        } else {
            line = candidate;
        }
    }

    lines.push(line);
    return lines;
}

async function downloadBug(text) {
    const canvas = document.createElement('canvas');
    canvas.width = 1200;
    canvas.height = 630;
    const context = canvas.getContext('2d');
    const page = getComputedStyle(document.body);
    const logo = document.querySelector('.medallion img');
    const display = page.getPropertyValue('--camelia-font-display');
    const body = page.getPropertyValue('--camelia-font-body');

    await Promise.all([
        logo.decode(),
        document.fonts.load(`700 56px ${display}`),
        document.fonts.load(`600 34px ${display}`),
        document.fonts.load(`500 22px ${body}`),
    ]);

    const card = getComputedStyle(document.querySelector('.bug-container'));
    const footer = getComputedStyle(document.querySelector('.site-footer'));
    const accent = getComputedStyle(document.querySelector('.hero h1 span')).color;

    context.fillStyle = page.backgroundColor;
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.beginPath();
    context.roundRect(56, 56, 1088, 518, 24);
    context.fillStyle = card.backgroundColor;
    context.fill();
    context.strokeStyle = card.borderTopColor;
    context.stroke();

    context.drawImage(logo, 1000, 84, 96, 96);
    context.textBaseline = 'middle';
    context.fillStyle = card.color;
    context.font = `700 56px ${display}`;
    const titlePrefix = 'À cause de ';
    context.fillText(titlePrefix, 104, 132);
    context.fillStyle = accent;
    context.fillText('Flash', 104 + context.measureText(titlePrefix).width, 132);

    context.fillStyle = card.color;
    context.font = `600 34px ${display}`;
    const lines = wrapText(context, text, 992);
    const lineHeight = Math.min(42, 250 / Math.max(1, lines.length - 1));
    const centerY = 346;
    lines.forEach((line, index) => {
        context.fillText(line, 104, centerY + (index - (lines.length - 1) / 2) * lineHeight, 992);
    });

    context.beginPath();
    context.moveTo(104, 497);
    context.lineTo(1096, 497);
    context.stroke();
    context.fillStyle = footer.color;
    context.font = `500 22px ${body}`;
    context.fillText('https://cila.camelia-studio.org/a-cause-de-flash/', 104, 536);

    const link = document.createElement('a');
    link.download = 'mon-bug-dofus.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}

async function generateBug() {
    const [hook, bug, feature] = await Promise.all(['hooks', 'bugs', 'features'].map(async name => {
        const response = await fetch(`data/${name}.json`);
        if (!response.ok) throw new Error(`Impossible de charger ${name}`);
        const items = (await response.json())[name];
        return items[Math.floor(Math.random() * items.length)];
    }));
    result.textContent = hook.includes('fait que') ? `${hook} ${feature}` : `${hook} ${bug}, ${feature}`;
}

function bindAction(button, busyLabel, action, failureMessage) {
    const label = button.querySelector('span');
    const buttonLabel = label.textContent;

    button.addEventListener('click', async () => {
        if (button.getAttribute('aria-disabled') === 'true') return;

        generateButton.setAttribute('aria-disabled', 'true');
        shareButton.setAttribute('aria-disabled', 'true');
        errorMessage.textContent = '';
        label.textContent = busyLabel;
        try {
            await action();
        } catch (error) {
            console.error(failureMessage, error);
            errorMessage.textContent = failureMessage;
        } finally {
            label.textContent = buttonLabel;
            generateButton.removeAttribute('aria-disabled');
            shareButton.removeAttribute('aria-disabled');
        }
    });

    button.disabled = false;
}

bindAction(generateButton, 'Génération…', generateBug, 'Impossible de générer un bug. Réessayez.');
bindAction(shareButton, 'Préparation…', () => downloadBug(result.textContent), 'Impossible de télécharger l’image. Réessayez.');
