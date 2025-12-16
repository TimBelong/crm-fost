<script>
    // Function to add a new transform to an element
    function addTransform(element, newTransform) {
        // Get the current transform value
        let currentTransform = element.style.transform;

        // If the new transform is a rotation, we need to handle it differently
        if (newTransform.startsWith('rotate')) {
            let newRotation = parseFloat(newTransform.match(/([-+]?[\d.]+)deg/)[1]);
            currentTransform = currentTransform.replace(/rotate\(([-+]?[\d.]+)deg\)/, '').trim();
            currentTransform += ` rotate(${newRotation}deg)`;
        } else if (newTransform.startsWith('scale')) {
            const newScale = parseFloat(newTransform.match(/([-+]?[\d.]+)/)[1]);
            currentTransform = currentTransform.replace(/scale\(([-+]?[\d.]+)\)/, '').trim();
            currentTransform += ` scale(${newScale})`;
        }
        // Handle other transformations
        else {
            currentTransform += ` ${newTransform}`;
        }

        // Set the updated transform
        element.style.transform = currentTransform.trim();
    }

    function initFsLightbox(lightbox, sources, thumbnailsEl) {

        lightbox.props.sources = sources;
        lightbox.props.type = 'image';
        lightbox.props.onZoomChange = function (event) {
            addTransform(lightbox.swc, `scale(${event.zv})`);
        };
        lightbox.rotation = 0;
        lightbox.props.customToolbarButtons = [{
            viewBox: "0 0 24 24",
            d: "M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12H6C6 8.68629 8.68629 6 12 6C15.3137 6 18 8.68629 18 12C18 15.3137 15.3137 18 12 18V22Z",
            width: "20px",
            height: "20px",
            title: "Rotate",
            onClick: function (instance) {

                if (lightbox.rotation >= 360) {
                    lightbox.rotation = 0;
                } else {
                    lightbox.rotation += 90;
                }

                let rotation = lightbox.rotation;

                // changeFileRotation(lightbox.props.sources[lightbox.props.sourceIndex].id, rotation);
                addTransform(lightbox.swc, `rotate(${rotation}deg)`);
            }
        }];

        lightbox.props.onInit = function () {
            let rotation = lightbox.rotation = 0;
            lightbox.swc.style.transform = `rotate(0deg)`;
        };

        lightbox.props.onShow = function () {
            let rotation = lightbox.rotation = 0;
            lightbox.swc.style.transform = `rotate(0deg)`;
        };

        lightbox.props.onSlideChange = function () {
            let rotation = lightbox.rotation = 0;
            lightbox.swc.style.transform = `rotate(0deg)`;
        };

        return lightbox;
    }
</script>

