/* global window, document */
(function () {
	'use strict';

	var stage = document.querySelector('[data-shelf]');
	if (!stage) {
		return;
	}

	var dataNode = document.getElementById('shelfData');
	var books = [];

	try {
		books = JSON.parse(dataNode ? dataNode.textContent : '[]');
	} catch (error) {
		books = [];
	}

	if (!Array.isArray(books) || !books.length) {
		return;
	}

	var slots = Array.prototype.slice.call(stage.querySelectorAll('.shelf-slot'));
	var display = document.getElementById('shelfDisplay');
	var bigBook = document.getElementById('shelfBigBook');
	var bigFace = bigBook ? bigBook.querySelector('.shelf-bigface') : null;
	var info = document.getElementById('shelfInfo');
	var live = document.getElementById('shelfLive');
	var close = document.getElementById('shelfClose');
	var back = document.getElementById('shelfBack');
	var title = document.getElementById('shelfTitle');
	var synopsis = document.getElementById('shelfSynopsis');
	var author = document.getElementById('shelfAuthor');
	var authorWrap = document.getElementById('shelfAuthorWrap');
	var level = document.getElementById('shelfLevel');
	var format = document.getElementById('shelfFormat');
	var category = document.getElementById('shelfCategory');
	var kicker = document.getElementById('shelfKicker');
	var pagerCount = document.getElementById('shelfPagerCount');
	var prev = document.getElementById('shelfPrev');
	var next = document.getElementById('shelfNext');
	var link = document.getElementById('shelfLink');
	var bigTitle = document.getElementById('shelfBigTitle');
	var bigCat = document.getElementById('shelfBigCat');
	var total = books.length;
	var active = null;
	var busy = false;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (!display || !bigBook || !info || !close || !slots.length) {
		return;
	}

	// Create typographic fallback content for a shelf slot face (not big face)
	function createTypographicFace(face, book) {
		if (!face || face.querySelector('.shelf-pub')) {
			return; // Already has fallback
		}
		var pub = document.createElement('span');
		pub.className = 'shelf-pub';
		pub.textContent = 'PUEBLO Y EDUCACIÓN';

		var bookTitle = document.createElement('span');
		bookTitle.className = 'shelf-booktitle';
		bookTitle.textContent = book.title || '';

		var cat = document.createElement('span');
		cat.className = 'shelf-cat';
		cat.textContent = book.category || 'Catálogo';

		face.appendChild(pub);
		face.appendChild(bookTitle);
		face.appendChild(cat);
	}

	// Handle image errors for shelf slot images (initial render)
	slots.forEach(function (slot, index) {
		var img = slot.querySelector('img');
		var face = slot.querySelector('.shelf-face');
		var book = books[index];
		if (img && face && book) {
			img.onerror = function () {
				this.remove();
				createTypographicFace(face, book);
			};
		}
	});

	function pad(number) {
		return (number < 10 ? '0' : '') + number;
	}

	function wait(milliseconds) {
		return new Promise(function (resolve) {
			window.setTimeout(resolve, milliseconds);
		});
	}

	function setLive(message) {
		if (live) {
			live.textContent = message;
		}
	}

	function fill(index) {
		var book = books[index];
		if (!book) {
			return;
		}

		bigBook.style.setProperty('--cover', book.coverColor || '#33435e');
		bigBook.style.setProperty('--accent', book.accentColor || '#aebdc8');
		bigTitle.textContent = book.title || '';
		bigTitle.classList.toggle('is-long', (book.title || '').length > 46);
		bigCat.textContent = book.category || '';

		if (bigFace) {
			var oldImage = bigFace.querySelector('img');
			if (oldImage) {
				oldImage.remove();
			}
			bigFace.classList.remove('has-image');

			if (book.cover) {
				var image = document.createElement('img');
				image.src = book.cover;
				image.alt = '';
				image.loading = 'eager';
				image.decoding = 'async';
				image.onerror = function () {
					this.remove();
					bigFace.classList.remove('has-image');
				};
				bigFace.insertBefore(image, bigFace.firstChild);
				bigFace.classList.add('has-image');
			}
		}

		title.textContent = book.title || '';
		synopsis.textContent = book.synopsis || '';
		author.textContent = book.author || '';
		authorWrap.hidden = !book.author;
		level.textContent = book.level || 'General';
		format.textContent = book.formats || 'Impreso';
		category.textContent = book.category || 'Catálogo';
		link.href = book.url || link.getAttribute('href');
		kicker.textContent = 'Obra ' + pad(index + 1) + ' / ' + pad(total);
		pagerCount.textContent = pad(index + 1) + ' / ' + pad(total);
	}

	function removeIds(node) {
		if (node.id) {
			node.removeAttribute('id');
		}

		Array.prototype.forEach.call(node.querySelectorAll('[id]'), function (child) {
			child.removeAttribute('id');
		});
	}

	function fixedClone(node) {
		var rect = node.getBoundingClientRect();
		var clone = node.cloneNode(true);

		removeIds(clone);
		clone.classList.add('shelf-fly');
		clone.setAttribute('aria-hidden', 'true');
		clone.removeAttribute('tabindex');
		clone.style.position = 'fixed';
		clone.style.left = rect.left + 'px';
		clone.style.top = rect.top + 'px';
		clone.style.width = rect.width + 'px';
		clone.style.height = rect.height + 'px';
		document.body.appendChild(clone);

		return { node: clone, rect: rect };
	}

	function animateClone(clone, sourceRect, targetRect, duration, rotation) {
		if (reduce || !clone.animate) {
			clone.remove();
			return Promise.resolve();
		}

		var dx = targetRect.left - sourceRect.left;
		var dy = targetRect.top - sourceRect.top;
		var scaleX = targetRect.width / sourceRect.width;
		var scaleY = targetRect.height / sourceRect.height;
		var startRotation = rotation || 0;

		return new Promise(function (resolve) {
			var animation = clone.animate([
				{ transform: 'translate(0, 0) rotate(' + startRotation + 'deg) scale(1, 1)' },
				{ transform: 'translate(' + dx + 'px, ' + dy + 'px) rotate(0deg) scale(' + scaleX + ', ' + scaleY + ')' }
			], {
				duration: duration,
				easing: 'cubic-bezier(.2, .75, .25, 1)',
				fill: 'forwards'
			});

			animation.onfinish = function () {
				clone.remove();
				resolve();
			};
			animation.oncancel = function () {
				clone.remove();
				resolve();
			};
		});
	}

	function openDisplay() {
		stage.classList.add('is-active');
		display.classList.add('is-on');
		display.removeAttribute('inert');
		display.setAttribute('aria-hidden', 'false');
	}

	function closeDisplay() {
		stage.classList.remove('is-active');
		display.classList.remove('is-on');
		display.setAttribute('aria-hidden', 'true');
		display.setAttribute('inert', '');
		close.hidden = true;
		info.classList.remove('is-ready');
		active = null;
	}

	function pull(index) {
		var slot = slots[index];
		var book = books[index];

		if (!slot || !book) {
			return Promise.resolve();
		}

		fill(index);
		openDisplay();
		info.classList.remove('is-ready');
		bigBook.style.opacity = '0';
		kicker.textContent = 'Sacando de la estantería…';
		setLive('Sacando ' + book.title);

		var source = fixedClone(slot);
		slot.classList.add('is-out');
		slot.setAttribute('aria-expanded', 'true');
		var targetRect = bigBook.getBoundingClientRect();

		if (reduce) {
			source.node.remove();
			bigBook.style.opacity = '1';
			info.classList.add('is-ready');
			close.hidden = false;
			kicker.textContent = 'Obra ' + pad(index + 1) + ' / ' + pad(total);
			active = index;
			setLive(book.title + ' en primer plano');
			return Promise.resolve();
		}

		return animateClone(source.node, source.rect, targetRect, 620, 0).then(function () {
			bigBook.style.opacity = '1';
			info.classList.add('is-ready');
			close.hidden = false;
			kicker.textContent = 'Obra ' + pad(index + 1) + ' / ' + pad(total);
			active = index;
			setLive(book.title + ' en primer plano');
		});
	}

	function putBack(index, keepOpen) {
		var slot = slots[index];
		var book = books[index];

		if (!slot || active === null) {
			return Promise.resolve();
		}

		info.classList.remove('is-ready');
		kicker.textContent = 'Guardando en la estantería…';
		setLive('Guardando ' + book.title);

		return wait(reduce ? 0 : 130).then(function () {
			var source = fixedClone(bigBook);
			bigBook.style.opacity = '0';
			var targetRect = slot.getBoundingClientRect();

			if (reduce) {
				source.node.remove();
				return;
			}

			return animateClone(source.node, source.rect, targetRect, 430, -2.5);
		}).then(function () {
			slot.classList.remove('is-out');
			slot.setAttribute('aria-expanded', 'false');
			active = null;

			if (!keepOpen) {
				closeDisplay();
				bigBook.style.opacity = '1';
			}
		});
	}

	function choose(index) {
		if (busy || index === active) {
			return;
		}

		busy = true;
		var first = active === null;
		var old = active;
		var sequence = first ? Promise.resolve() : putBack(old, true);

		sequence.then(function () {
			return pull(index);
		}).then(function () {
			busy = false;
			if (first) {
				close.focus({ preventScroll: true });
			}
		}).catch(function () {
			busy = false;
		});
	}

	function focusSlot(slot) {
		if (!slot) {
			return;
		}

		window.setTimeout(function () {
			if (active === null) {
				slot.getBoundingClientRect();
				slot.focus({ preventScroll: true });
			}
		}, 120);
	}

	function closeBook() {
		if (busy || active === null) {
			return;
		}

		busy = true;
		var old = active;

		putBack(old, false).then(function () {
			setLive('Libro guardado');
			busy = false;
			focusSlot(slots[old]);
		}).catch(function () {
			busy = false;
		});
	}

	slots.forEach(function (slot) {
		slot.addEventListener('click', function (event) {
			if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
				return;
			}

			event.preventDefault();
			choose(parseInt(slot.getAttribute('data-index'), 10));
		});
	});

	close.addEventListener('click', closeBook);
	back.addEventListener('click', closeBook);
	prev.addEventListener('click', function () {
		if (active !== null) {
			choose((active + total - 1) % total);
		}
	});
	next.addEventListener('click', function () {
		if (active !== null) {
			choose((active + 1) % total);
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && active !== null) {
			closeBook();
		}
	});
})();