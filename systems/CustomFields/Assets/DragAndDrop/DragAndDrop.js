'use strict';
console.log('Drag And Drop Loading!');
var currentDraggableItem = null;
function InitDragAndDrop() {
    var DragContainers = document.querySelectorAll('.drag-and-drop-container');
    if(DragContainers) {
        DragContainers.forEach(function(drag) {
            var dragItems = drag.querySelectorAll('[draggable="true"]');
            if(dragItems) {
                dragItems.forEach(function(draggable) {
                    draggable.addEventListener('dragstart', function() {
                        currentDraggableItem = draggable;
                    });

                    draggable.addEventListener('dragover', function(e) {
                        e.preventDefault();
                    });

                    draggable.addEventListener('drop', function() {
                        if(currentDraggableItem && (this.nextSibling.tagName && this.nextSibling.getAttribute('draggable'))) {
                            drag.insertBefore(currentDraggableItem, this.nextSibling);
                            this.classList.remove('over');
                            currentDraggableItem = null;
                        }
                    });
                    draggable.addEventListener('dragenter', function() {
                        this.classList.add('over');
                    });
                    draggable.addEventListener('dragleave', function() {
                        this.classList.remove('over');
                    });
                });
            }
        });
    }
}