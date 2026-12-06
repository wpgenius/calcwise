import { beforeEach, describe, expect, it, vi } from 'vitest';

/**
 * Load a fresh copy of the runtime (window.kalcy).
 *
 * @return {Promise<Object>} window.kalcy.
 */
async function loadRuntime() {
	vi.resetModules();
	delete window.kalcy;
	await import( '../../src/runtime/index.js' );
	return window.kalcy;
}

/**
 * A calculator element as the server renders it (no fields needed here).
 *
 * @param {string} type Calculator type.
 * @param {string} id   Element ID.
 * @return {HTMLElement} Element, added to the page.
 */
function calculator( type, id ) {
	const element = document.createElement( 'div' );
	element.className = 'kalcy-calculator';
	element.id = id;
	element.dataset.kalcyType = type;
	element.dataset.kalcySettings = '{}';
	document.body.appendChild( element );
	return element;
}

beforeEach( () => {
	document.body.innerHTML = '';
} );

describe( 'init', () => {
	it( 'starts the other calculators when one fails to start', async () => {
		const runtime = await loadRuntime();
		calculator( 'broken', 'kalcy-1' );
		const good = calculator( 'good', 'kalcy-2' );
		const error = vi
			.spyOn( console, 'error' )
			.mockImplementation( () => {} );

		runtime.register( 'broken', () => {
			throw new Error( 'boom' );
		} );
		const started = [];
		runtime.register( 'good', ( element ) => started.push( element ) );

		expect( started ).toEqual( [ good ] );
		expect( error ).toHaveBeenCalled();
		error.mockRestore();
	} );

	it( 'destroys instances whose markup was removed (editor preview refreshes)', async () => {
		const runtime = await loadRuntime();
		const destroy = vi.fn();
		const first = calculator( 'sip', 'kalcy-1' );
		runtime.register( 'sip', () => ( { destroy } ) );

		first.remove();
		calculator( 'sip', 'kalcy-1' );
		runtime.init();

		expect( destroy ).toHaveBeenCalledTimes( 1 );
	} );

	it( 'destroys the instances in a container on request', async () => {
		const runtime = await loadRuntime();
		const destroy = vi.fn();
		const element = calculator( 'sip', 'kalcy-1' );
		runtime.register( 'sip', () => ( { destroy } ) );

		runtime.destroy( document.body );

		expect( destroy ).toHaveBeenCalledTimes( 1 );
		expect( element.dataset.kalcyReady ).toBeUndefined();
		// It can be started again afterwards.
		runtime.init();
		expect( element.dataset.kalcyReady ).toBe( '1' );
	} );
} );
