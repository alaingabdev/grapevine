# Building the JavaScript

```` bash
cd assets/components/commerce/backend/
npm install
# make some coffee or tea
npm run build:es6
# Or to watch for changes:
# npm run build:es6watch
````

# Working with Semantic UI

```` bash
cd assets/components/commerce/backend/semantic/
gulp build-css
````

This guide covers the installation of Semantic UI, including a custom Commerce theme.

While you could of course use the default semantic.css file and add your own styling on top of that (or even worse: hack the file itself), but that's probably not how you want to roll.

So instead, let's install Semantic UI ourselves and edit the site theme from there. This gives you the power and flexibility of using variables, plus it keeps things neat and upgradeable. For the steps listed below, you'll need the following tools installed and running on your system:

- Node.js
- Node Package Manager (NPM)
- gulp-cli (global)

Ok, here we go!

## Installing Semantic UI

Open a terminal window, navigate to your project root folder and run:

```` bash
$ sudo npm install semantic-ui --save
````

Follow the instructions in the installer, choose express or advanced when asked if you want to update the installation paths.

- Point Semantic UI to the desired folder location, like assets/semantic/
- If you are certain you won't be using specific UI components in your project, you can disable them now already. The more you disable here, the faster the build process will be. No worries though if you don't know this yet; you can always disable them later through a config file.
- Lots of mumbo jumbo will flash through your terminal, and you will hopefully have a fresh Semantic UI install.

## Building Semantic UI

To build Semantic UI, go to the assets/semantic/ folder inside your project and run:

```` bash 
$gulp build
````

This builds all the CSS and JavaScript files in 1 go. If you are only working on 1 of these, you can also build the CSS or JS separately by running either gulp build-css or gulp build-js.

There is one downside to this process though: the duration of this build process is quite long. Mine is currently around 15-20 seconds for the whole thing, meaning you'll have to wait this long every time you want to see a styling update applied. This is a huge disturbance in your development flow, especially if you're used to working with something like BrowserSync (which provides real-time updates of your stylesheet across a number of connected browsers and devices). 

This can be a dealbreaker to some front-enders, but I've learned to live with it. Now I'm adjusting the styles in the inspector first, before applying them to the actual SUI files. It forces you to think first about what you're trying to achieve. I noticed that after a while, you'll start to get it right the first time around a little more, effectively taking some of the trial and error out of your workflow. It's still not ideal though, but it works. And besides: because you're using separate components and themes now to structure your styling, you'll find yourself spending much less time writing CSS anyway.

## Learning Semantic UI

For anyone who wants to tweak the default styling, it's probably good to walk through some of the basic concepts of Semantic UI. I'm saving the question of why I chose Semantic UI (or SUI in short) for a separate article and will focus here on how it works instead.

## Theming structure

One of the best things about Semantic UI is the amount of control it gives you over the styling of your project. It has an intelligent theming mechanism that lets you modify or override each component individually, and on different levels. This means you can pinpoint very accurately where to use the defaults and where to intervene.

First, let's look at the various levels at which you can jump in and change some styling. Each level has its own physical location in the SUI folder structure: a theme folder. These theme folders are loaded in a specific order if you build Semantic UI, meaning they will inherit all settings from the theme below and add (or process) the stuff inside the theme folder on top of that.

So which locations do you need to keep an eye on?

### Default theme

Location: semantic/src/themes/default/
Inherits from: semantic/src/definitions/

Don't edit anything in these locations yet!

### Themes included with Semantic UI

Location: semantic/src/themes/**
Inherits from: semantic/src/definitions/

### The Commerce theme

Location: semantic/src/themes/commerce/
Inherits from: semantic/src/definitions/

### Global styles

### Project-specific styling

Location: semantic/src/site
Inherits from: semantic/src/themes/**

### Global project styling

Location: semantic/src/site/global

(Other approach)

You can think of these theme files as a layered structure. The bottom layer contains the defaults. Without any tinkering from your side, these will always be loaded. If you are not satisfied with any of the defaults, you can turn to themes for help. This is the second layer. Themes are presets that change the defaults in a certain way, and they can be applied per component. So if you are happy with the default grid, but not with the default buttons, you can change the theme for all buttons to something else. This can be done in the theme.config file. When you install Semantic UI, you'll see that each component will already have a few alternative themes available, with names like "chubby", "material" or "github". That name already reveals a great deal about how the appearance of that component will be altered. You can preview all the available themes too inside the Semantic UI documentation.

You can also create your own themes. If you are working on a web project where design elements might be reused in the future, this is a good way to go. You can maintain the styling of different projects through a centralized theme. I also did this for Romanesco, in case you're looking for an example.

Creating a theme is fairly straight-forward. Semantic UI will be looking for themes inside the 'semantic/src/themes/' folder. You can create a new folder there, but it's easier to just copy and rename the default folder. Then you'll see that all the components will have the correct folder structure already. Each component will be represented by 2 files: a .variables file and a .overrides file. The file extensions speak for themselves here: all your custom CSS will go into .overrides and if any variables need to be changed, just add them to .variables.
The most important thing to remember here, is that you only need to define the changes you want to make to the defaults. You don't have to add any existing CSS or variables here, because it will always fall back on the defaults if nothing is entered. So just your edits will do.

Since Semantic UI uses LESS for pre-processing you could use LESS functions and mixins here if you want, but I advice against that. It will be more difficult to convert it later, for example if Semantic UI 4.0 would switch to native CSS variables.

The third layer is the Site folder. The changes you put in here will always be loaded and will override anything in the theme files below. Regardless of which theme you assigned to a component in theme.config. The idea is that any change that's specific to the project (logo, branding, custom components)  will be located in the Site folder. Also: if you don't want to do any theming at all, the site folder is the place to work from.

(Mention the Globals still)

To summarize: the theming structure is a bit like a deck of soil. The top layer is the Site folder, followed by a layer of either your custom themes, or SUI presets. And on the bottom are the defaults. The nutrients inside the soil can only trickle down into the layers below, meaning you will always have the option to override something. And the default layer on the bottom provides the roots of your crops with a proven compound to grow on. One that has been (organically) evolving over the years and that also still receives regular updates from its farming cooperative.

## How to tell Semantic UI which themes to use

OK, so now you know where all the themes are located, but how does Semantic UI know which themes you want to use? The key is in the following folder:

```
semantic/src/theme.config
```

If you open theme.config, you'll see a list of all the available elements inside Semantic UI. By default all of them will be set to "default", but as you may have guessed already, you can enter any available theme you like here to override the default one.

## How to change the CSS or add your own

## How to "talk" to your HTML

## How to combine the various components