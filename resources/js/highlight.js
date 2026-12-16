import hljs from 'highlight.js';
import 'highlight.js/styles/github-dark-dimmed.css';
import '../css/highlight.css';

const highlightCodeBlocks = () => {
	document.querySelectorAll('pre.ql-syntax, pre code').forEach((block) => {
		if (!block.classList.contains('hljs')) {
			hljs.highlightElement(block);
		}

		// Code blocks scroll horizontally, so keyboard users need to be able to focus them.
		block.setAttribute('tabindex', '0');
	});

	// Quill 2 saves code blocks as divs (one per line) instead of <pre>.
	document.querySelectorAll('.ql-code-block-container').forEach((container) => {
		container.querySelectorAll('.ql-code-block').forEach((line) => {
			if (line.classList.contains('hljs')) {
				return;
			}

			const language = line.dataset.language;
			if (language && language !== 'undefined' && hljs.getLanguage(language)) {
				line.innerHTML = hljs.highlight(line.textContent, { language, ignoreIllegals: true }).value;
				line.classList.add('hljs');
			} else {
				hljs.highlightElement(line);
			}
		});

		container.setAttribute('tabindex', '0');
	});
};

document.addEventListener('DOMContentLoaded', highlightCodeBlocks);
