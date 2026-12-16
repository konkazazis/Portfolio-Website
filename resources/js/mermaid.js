import mermaid from 'mermaid';

const MERMAID_PATTERN = /^(graph|flowchart|sequenceDiagram|classDiagram|stateDiagram(?:-v2)?|erDiagram|gantt|pie|journey|gitGraph|mindmap|timeline|quadrantChart|xychart|sankey|requirementDiagram|C4Context)\b/m;

let renderCounter = 0;

const renderMermaidBlocks = async () => {
	mermaid.initialize({ startOnLoad: false, theme: 'base' });

	// Quill 2 saves code blocks as .ql-code-block-container > .ql-code-block (one div per line).
	const quillBlocks = [...document.querySelectorAll('.ql-code-block-container')].map((container) => ({
		element: container,
		text: [...container.querySelectorAll('.ql-code-block')].map((line) => line.textContent).join('\n'),
	}));

	// Fallback for plain <pre><code> blocks not produced by Quill.
	const preBlocks = [...document.querySelectorAll('pre code')].map((code) => ({
		element: code.closest('pre') ?? code,
		text: code.textContent,
	}));

	const blocks = [...quillBlocks, ...preBlocks].filter(({ text }) => MERMAID_PATTERN.test(text.trim()));

	for (const { element, text } of blocks) {
		try {
			const { svg } = await mermaid.render(`mermaid-${++renderCounter}`, text.trim());
			const figure = document.createElement('figure');
			figure.className = 'mermaid-diagram flex justify-center my-8 overflow-x-auto';
			figure.innerHTML = svg;
			element.replaceWith(figure);
		} catch {
			// Not valid Mermaid after all — leave the code block as-is.
		}
	}
};

document.addEventListener('DOMContentLoaded', renderMermaidBlocks);
