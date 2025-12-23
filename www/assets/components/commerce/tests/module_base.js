Ext.onReady(function() {
    var test_base = MODx.load({xtype: 'commerce-page-base'});

    QUnit.test( "loading base class ", function( assert ) {
        assert.ok( test_base instanceof Commerce.page.Base, "Got an instance of Commerce.page.Base" );
    });

    QUnit.test("testing _getButtons with various options", function(assert) {
        var emptyMenu = test_base._getButtons({}, []);
        assert.deepEqual(emptyMenu, [], "Calling getButtons with no config and no menu results in an empty menu definition");

        var menuWithHelpOnly = test_base._getButtons({
            helpUrl: 'foo'
        }, []);
        assert.equal(menuWithHelpOnly.length, 1, 'Menu with help button only should have a length of 1');
        assert.deepEqual(menuWithHelpOnly[0].handler, MODx.loadHelpPane, "Button should be a help button with MODx.loadHelpPane");

        var menuWithEmptyHelpOnly = test_base._getButtons({
            helpUrl: ''
        }, []);
        assert.deepEqual(menuWithEmptyHelpOnly, [], "Calling getButtons with an empty helpUrl should result in an empty menu");
        var menuWithBooleanHelpOnly = test_base._getButtons({
            helpUrl: false
        }, []);
        assert.deepEqual(menuWithBooleanHelpOnly, [], "Calling getButtons with a boolean false helpUrl should result in an empty menu");
        assert.deepEqual(menuWithEmptyHelpOnly, [], "Calling getButtons with an empty helpUrl should result in an empty menu");
        var menuWithBooleanTrueHelpOnly = test_base._getButtons({
            helpUrl: true
        }, []);
        assert.deepEqual(menuWithBooleanTrueHelpOnly, [], "Calling getButtons with a boolean true helpUrl should result in an empty menu");

        var menuWithModulesOnly = test_base._getButtons({}, [{
            active: true,
            href: '?foo',
            name: 'Active One'
        },{
            active: false,
            href: '?bar',
            name: 'Inactive Item'
        }]);
        assert.deepEqual(menuWithModulesOnly.length, 1, 'Menu with modules menu only should have a length of 1');
        assert.deepEqual(menuWithModulesOnly[0].menu.length, 2, 'Menu button should have two items');
        assert.deepEqual(menuWithModulesOnly[0].menu[0].text, 'Active One', 'The first one should have Active One as text');
        assert.deepEqual(menuWithModulesOnly[0].menu[0].canActivate, false, 'The first one is active, so should not be able to be activated');
        assert.deepEqual(menuWithModulesOnly[0].menu[1].canActivate, true, 'The second one is not active, so should be able to be activated');

        var fullMenu = test_base._getButtons({
            helpUrl: 'foo.com'
        },

            [{
            active: true,
            href: '?foo',
            name: 'Active One'
        },{
            active: false,
            href: '?bar',
            name: 'Inactive Item'
        }],

            [{
            text: 'First button',
            handler: Ext.emptyFn
        },{
            text: 'Second button',
            handler: Ext.emptyFn
        },{
            text: 'Third button',
            handler: Ext.emptyFn
        }]);
        assert.deepEqual(fullMenu.length, 6, 'Menu with help button, modules menu and 3 custom button should have 6 items (cause of separator between help + menu)');
    });
});
