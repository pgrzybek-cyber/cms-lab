(function (blocks, element, blockEditor, ServerSideRender) {
    var el = element.createElement;
    blocks.registerBlockType('mf-child/info-firmy', {
        edit: function (props) {
            return el(
                'div',
                blockEditor.useBlockProps(),
                el(ServerSideRender, {
                    block: 'mf-child/info-firmy',
                    attributes: props.attributes,
                })
            );
        },
        save: function () {
            return null;
        },
    });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.serverSideRender);
