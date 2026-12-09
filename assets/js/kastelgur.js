/*
 * KASTELGUR interactions
 * 1. Try-again counter (saved in the visitor's browser)
 * 2. Map markers: tap / click to open a popup, tap anywhere to close
 * 3. Heroes: click / tap to show the action pose + description
 */

const COUNTER_KEY = 'kastelgurReturns';

function getCount() {
	try {
		return parseInt(localStorage.getItem(COUNTER_KEY) || '0', 10);
	} catch (error) {
		return 0;
	}
}

function initCounter() {
	document.querySelectorAll('.k-counter').forEach((el) => {
		el.textContent = getCount();
	});

	document.querySelectorAll('.k-try-again').forEach((link) => {
		link.addEventListener('click', () => {
			try {
				localStorage.setItem(COUNTER_KEY, getCount() + 1);
			} catch (error) {
				// storage blocked (e.g. private mode): the link still works
			}
		});
	});
}

function initMap() {
	const markers = document.querySelectorAll('.k-marker');
	if (!markers.length) {
		return;
	}

	const closeAll = (except) => {
		markers.forEach((marker) => {
			if (marker !== except) {
				marker.classList.remove('is-open');
				marker.setAttribute('aria-expanded', 'false');
			}
		});
	};

	markers.forEach((marker) => {
		marker.addEventListener('click', (event) => {
			event.stopPropagation();
			const isOpen = marker.classList.toggle('is-open');
			marker.setAttribute('aria-expanded', String(isOpen));
			closeAll(marker);
		});
	});

	// tap / click anywhere else closes the popup
	document.addEventListener('click', () => closeAll(null));
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			closeAll(null);
		}
	});
}

function initHeroes() {
	document.querySelectorAll('.k-hero').forEach((hero) => {
		const toggle = () => {
			const isOpen = hero.classList.toggle('is-open');
			hero.setAttribute('aria-pressed', String(isOpen));
		};

		hero.addEventListener('click', toggle);
		hero.addEventListener('keydown', (event) => {
			if (event.key === 'Enter' || event.key === ' ') {
				event.preventDefault();
				toggle();
			}
		});
	});
}

document.addEventListener('DOMContentLoaded', () => {
	initCounter();
	initMap();
	initHeroes();
});
