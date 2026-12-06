const terminal = document.querySelector('.terminal');
const request = terminal.querySelector('#rpc-request');
const requestHighlight = terminal.querySelector('.terminal-highlight');
const response = terminal.querySelector('#rpc-response');
const exampleButtons = terminal.querySelectorAll('[data-example]');
const single = JSON.parse(request.defaultValue);

const orders = {
    731: { status: 'held', reason: 'Out of stock' },
    732: { status: 'shipped' },
};

const examples = {
    single,
    notification: {
        jsonrpc: '2.0',
        method: 'order@recordScan',
        params: single.params,
    },
    batch: [
        single,
        { ...single, params: { order_id: 732 }, id: '2' },
    ],
};

const exampleRequests = Object.fromEntries(Object.entries(examples).map(([name, value]) => [
    name,
    JSON.stringify(value, null, 2),
]));

function error(code, message, id = null) {
    return { jsonrpc: '2.0', error: { code, message }, id };
}

function handleCall(call) {
    if (!call || call.jsonrpc !== '2.0' || typeof call.method !== 'string') {
        return error(-32600, 'Invalid Request');
    }

    const notification = !Object.hasOwn(call, 'id');
    const { id, params } = call;

    if (!notification && id !== null && typeof id !== 'string' && !Number.isFinite(id)) {
        return error(-32600, 'Invalid Request');
    }

    if (notification) {
        return null;
    }

    if (call.method !== 'order@getStatus' && call.method !== 'order@recordScan') {
        return error(-32601, 'Method not found', id);
    }

    const orderId = params?.order_id;
    if (!Number.isSafeInteger(orderId) || orderId < 1) {
        return error(-32602, 'Invalid params', id);
    }

    const order = orders[orderId];
    if (!order) {
        return error(4040, 'Order not found', id);
    }

    const result = call.method === 'order@getStatus' ? { order_id: orderId, ...order } : { recorded: true };

    return { jsonrpc: '2.0', result, id };
}

function handleRequest(input) {
    let calls;

    try {
        calls = JSON.parse(input);
    } catch (parseError) {
        return error(-32700, 'Parse error');
    }

    if (!Array.isArray(calls)) {
        return handleCall(calls);
    }

    if (calls.length === 0) {
        return error(-32600, 'Invalid Request');
    }

    const replies = calls.map(handleCall).filter(reply => reply !== null);
    return replies.length ? replies : null;
}

function highlightJson(element, source) {
    const fragment = document.createDocumentFragment();
    const tokens = /"(?:\\.|[^"\\\n])*"?|-?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?|\b(?:true|false|null)\b/g;
    const propertySeparator = /\s*:/y;
    let offset = 0;

    for (const match of source.matchAll(tokens)) {
        const [text] = match;
        fragment.append(source.slice(offset, match.index));
        offset = match.index + text.length;
        propertySeparator.lastIndex = offset;

        const token = document.createElement('span');
        if (text.startsWith('"')) {
            token.className = propertySeparator.test(source) ? 'hl-value' : 'hl-value2';
        } else {
            token.className = /^[-\d]/.test(text) ? 'hl-number' : 'hl-literal';
        }
        token.textContent = text;
        fragment.append(token);
    }

    fragment.append(source.slice(offset));
    element.replaceChildren(fragment);
}

function updatePlayground() {
    const source = request.value;
    highlightJson(requestHighlight, source.endsWith('\n') ? source + '\n' : source);

    const reply = handleRequest(source);
    if (reply === null) {
        response.textContent = 'No response for a notification.';
    } else {
        highlightJson(response, JSON.stringify(reply, null, 2));
    }

    for (const button of exampleButtons) {
        button.setAttribute('aria-pressed', String(source === exampleRequests[button.dataset.example]));
    }
}

for (const button of exampleButtons) {
    button.addEventListener('click', () => {
        request.value = exampleRequests[button.dataset.example];
        updatePlayground();
    });
    button.disabled = false;
}

request.addEventListener('input', updatePlayground);
updatePlayground();
request.classList.add('is-highlighted');
request.readOnly = false;
