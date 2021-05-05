Local plugin courserequest
=======================

This file is part of the local_courserequest plugin for Moodle - <http://moodle.org/>

*Author:*   Thomas Niedermaier

*Copyright:* 2021 [Medizinische Universität Wien](https://meduniwien.ac.at)

*License:*   [GNU GPL v3 or later](http://www.gnu.org/copyleft/gpl.html)


Description
-----------

This Moodle plugin uses the idnumber field of course modules (activities and ressources) to provide a permanent address to this course module.


Requirements
------------

This plugin is tested against Moodle 3.9+


Motivation for this plugin
--------------------------

You can use this static relative addresses across moodle installations and you can renew the content without the need to spread a new address.

Installation
------------

Install the plugin like any other plugin to folder
/local/courserequest

See http://docs.moodle.org/en/Installing_plugins for details on installing Moodle plugins


Usage
----------------

After installing the plugin, you can use values in the idnumber field of your course modules as part of a permanent link address.

For example a value of "generalhelppage" in the idnumber field of a page course module would provide this permanent link: 
```
https://yourmoodle.com/local/courserequest/view.php?id=generalhelppage.
```


Settings
------------------------------

None.


How this plugin works
---------------------

If you enter the address 
```
https://yourmoodle.com/local/courserequest/view.php?id=My static page 
```
in the browser's address bar, the plugin requires a login before it searches for "My static page" in the idnumber fields of all course modules in this moodle.

If (only) one course module is found you will be redirected to this course module.

If no course module was found a message informs you about that.

If the plugin finds more than one course modules with this idnumber (Be aware: The idnumber has to be unique only within a course!) the plugin lists this course modules as links and you can click the right course module to get there.

NOTICE: Only modules visible to the active user are taken into account!!

It is no problem to have spaces and special characters in the idnumber. The browsers urlencode them automatically.


Plugin repositories
-------------------

TODO: This plugin will be published and regularly updated in the Moodle plugins repository:
~~http://moodle.org/plugins/view/local_courserequest~~


Bug and problem reports / Support requests
------------------------------------------

TODO: Please report bugs and problems on moodle.org:
~~http://moodle.org/plugins/view/local_courserequest~~


Moodle release support
----------------------

Due to limited resources, this plugin is only maintained for the most recent major release of Moodle as well as the most recent LTS release of Moodle. Bugfixes are backported to the LTS release. However, new features and improvements are not necessarily backported to the LTS release.

Apart from these maintained releases, previous versions of this plugin which work in legacy major releases of Moodle are still available as-is without any further updates in the Moodle Plugins repository.

There may be several weeks after a new major release of Moodle has been published until we can do a compatibility check and fix problems if necessary. If you encounter problems with a new major release of Moodle - or can confirm that this plugin still works with a new major release - please let us know on Github.

If you are running a legacy version of Moodle, but want or need to run the latest version of this plugin, you can get the latest version of the plugin, remove the line starting with $plugin->requires from version.php and use this latest plugin version then on your legacy Moodle. However, please note that you will run this setup completely at your own risk. We can't support this approach in any way and there is an undeniable risk for erratic behavior.


Translating this plugin
-----------------------

This Moodle plugin is shipped with an english language pack only. All translations into other languages must be managed through AMOS (https://lang.moodle.org) by what they will become part of Moodle's official language pack.

As the plugin creator, we manage the translation into german for our own local needs on AMOS. Please contribute your translation into all other languages in AMOS where they will be reviewed by the official language pack maintainers for Moodle.


Copyright
---------

Medical University of Vienna, Department ITSC, Thomas Niedermaier
