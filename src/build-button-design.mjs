// Development-only recipe for the readable runtime distributed with NiceMenu.
import { readFile, writeFile } from 'node:fs/promises';
import { pathToFileURL } from 'node:url';

export function compileButtonDesign(ts, source) {
	const { outputText, diagnostics } = ts.transpileModule(source, {
		compilerOptions: { target: ts.ScriptTarget.ES2022, module: ts.ModuleKind.ES2022 },
		reportDiagnostics: true,
	});
	if (diagnostics?.some(diagnostic => diagnostic.category === ts.DiagnosticCategory.Error)) {
		throw new Error('Unable to compile the shared NiceMenu button design.');
	}
	return '/* Generated from src/button-design.ts. Do not edit. */\n(function(){\n' +
		outputText.replace(/^export (?=(?:const|function) )/gm, '') +
		'\nwindow.NiceMenuButtonDesign = { buttonDesign, buttonStyle };\n}());\n';
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
	const { default: ts } = await import('typescript');
	const source = await readFile(new URL('./button-design.ts', import.meta.url), 'utf8');
	await writeFile(new URL('../assets/button-design.js', import.meta.url), compileButtonDesign(ts, source));
}
