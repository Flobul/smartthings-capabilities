###############################################################################################
## Ce script permet de récupérer les capabilities SmartThings depuis son compte SmartThings. ##
## Il permet aussi de récupérer les capabilities ajoutés manuellement ($customAdded).        ##
## Il faut mettre ce script dans un bloc code de scénario Jeedom.                            ##
## Dernière mise à jour : 27/04/2025                                                         ##
## Créé par Flobul pour Jeedom                                                               ##
###############################################################################################
$url_capabilities = 'https://api.smartthings.com/v1/capabilities';
$custom_token = ""; //entrez votre token ici
$plugin_token = config::byKey('token','smartthings',""); //ou laissez le code le récupérer dans le plugin (plugin obligatoire)

if ($custom_token != "") $token = $custom_token;
elseif($plugin_token != '' ) $token = $plugin_token;

global $tmp_dir;
$tmp_dir = '/tmp/jeedom/smartthings';
$i = 0;
/** Ajout manuel de capabilities non implémentées dans ST **/
$customAdded = array(
	"airConditionerOptionalMode",
	"custom.accessibility",
	"custom.airConditionerOdorController",
	"custom.airConditionerOptionalMode",
	"custom.airConditionerTropicalNightMode",
	"custom.autoCleaningMode",
	"samsungvd.ambient",
	"samsungvd.ambient18",
	"samsungvd.ambientContent",
	"samsungce.autoDispenseDetergent",
	"samsungce.autoDispenseSoftener",
	"samsungce.customRecipe",
	"samsungce.detergentState",
	"samsungce.doorState",
	"samsungce.driverVersion",
	"custom.deodorFilter",
	"custom.deviceInfo",
	"custom.deviceDependencyStatus",
	"custom.deviceReportStateConfiguration",
	"custom.doNotDisturbMode",
	"custom.dryerWrinklePrevent",
	"custom.dryerDryLevel",
	"samsungce.dryerAutoCycleLink",
	"samsungce.dryerCycle",
	"custom.dthVersion",
	"custom.dustFilter",
	"tag.e2eEncryption",
	"custom.electricHepaFilter",
	"custom.energyType",
	"custom.error",
	"custom.fridgeMode",
	"custom.hepaFilter",
	"tag.factoryReset",
	"samsungvd.firmwareVersion",
	"samsungtv.firmwareVersion",
	"custom.jobBeginningStatus",
	"samsungce.kidsLock",
	"custom.launchapp",
	"samsungvd.mediaInputSource",
	"custom.outingMode",
	"custom.ovenCavityStatus",
	"custom.periodicSensing",
	"custom.picturemode",
	"custom.recording",
	"custom.spiMode",
	"custom.supportedOptions",
	"custom.thermostatSetpointControl",
	"custom.soundmode",
	"custom.tvsearch",
	"samsungce.softenerOrder",
	"samsungce.softenerState",
	"samsungtv.supportsPowerOnByOcf",
	"tag.searchingStatus",
	"tag.tagStatus",
	"tag.tagButton",
	"tag.updatedInfo",
	"custom.veryFineDustFilter",
	"custom.washerAutoDetergent",
	"custom.washerAutoSoftener",
	"samsungce.deviceIdentification",
	"samsungce.washerBubbleSoak",
	"samsungce.washerCycle",
	"samsungce.washerCyclePreset",
	"samsungce.waterConsumptionReport",
	"samsungce.washerWashingTime",
	"samsungce.washerWaterLevel",
	"samsungce.washerWaterValve",
	"samsungce.unavailableCapabilities",
	"samsungce.airConditionerReserveRuleSets",
	"samsungce.airConditionerBeep",
	"samsungce.deviceGuard",
	"samsungce.fileTransfer",
	"samsungce.wifiConnectionInfo",
	"samsungce.airDeviceOptionCodes",
	"samsungce.absenceMonitoring",
	"samsungce.quickControl",
	"samsungce.welcomeCooling",
	"samsungce.welcomeMessage",
	"samsungce.washerDelayEnd",
	"samsungce.washerFreezePrevent",
	"custom.washerRinseCycles",
	"custom.washerSoilLevel",
	"custom.washerSpinLevel",
	"custom.washerWaterTemperature",
	"custom.waterFilter",
	"custom.dishwasherDelayStartTime",
	"custom.dishwasherDiagnosis",
	"custom.dishwasherSuppSelectedZone",
	"custom.dishwasherSelectedZone",
	"custom.dishwasherSuppZoneBooster",
	"custom.dishwasherZoneBooster",
	"custom.dishwasherSuppSpeedBooster",
	"custom.dishwasherSpeedBooster",
	"custom.dishwasherSuppSanitize",
	"custom.dishwasherSanitize",
	"custom.dishwasherSuppHighTempDry",
	"custom.dishwasherHighTempDry",
	"custom.dishwasherSuppOptions",
	"custom.dishwasherOperatingPercentage",
	"custom.dishwasherOperatingProgress",
	"custom.dishwasherOperatingSuppProgress",
	"custom.dishwasherKidsLock",
	"custom.virusDoctorMode",
	"custom.disabledCapabilities",
	"custom.disabledComponents",
	"custom.robotCleanerSmartTurboMode",
	"custom.robotCleanerSoundSet",
	"custom.robotCleanerSmartControl",
	"custom.robotCleanerRepeatCleanOption",
	"custom.robotCleanerBatteryFullStatus",
	"custom.robotCleanerRepeatCleanSupport",
	"custom.robotCleanerSuctionType",
	"custom.robotCleanerHistorySupport",
	"custom.robotCleanerEnergyMonitorSupport",
	"custom.robotCleanerReserveCleanType",
	"custom.robotCleanerHrmSupport",
	"custom.robotCleanerBehavior",
	"custom.steamClosetOperatingState",
	"custom.steamClosetCourse",
	"custom.steamClosetWrinklePrevent",
	"custom.steamClosetSilentMode",
	"custom.lowerDevicePower",
	"custom.airQualityMaxLevel",
	"custom.airPurifierOperationMode",
	"custom.welcomeCareMode",
	"custom.filterUsageTime",
	"samsungce.lamp",
	"custom.washerAddwashAlarm",
	"tag.uwbActivation",
	"samsungce.dryerDryingTime",
	"samsungce.dryerCyclePreset",
	"samsungce.dryerDryingTemperature",
	"samsungce.powerFreeze",
	"samsungce.powerCool",
	"samsungvd.supportsPowerOnByOcf",
	"samsungce.robotCleanerCleaningMode",
	"samsungce.robotCleanerOperatingState",
	"samsungce.softwareUpdate",
	"samsungce.dongleSoftwareInstallation",
	"samsungce.fridgePantryInfo",
	"samsungce.fridgePantryMode",
	"samsungce.viewInside",
	"custom.cooktopOperatingState",
	"samsungce.kidsLockControl",
	"samsungce.definedRecipe",
	"samsungce.ovenMode",
	"samsungce.ovenOperatingState",
	"samsungce.kitchenModeSpecification",
	"samsungce.kitchenDeviceDefaults",
	"samsungce.meatProbe",
	"samsungvd.groupInfo",
	"signalahead13665.pauseresumev2",
	"signalahead13665.startstopprogramv2",
	"signalahead13665.ovenprogramsv2",
	"signalahead13665.programdurationv2",
	"signalahead13665.applianceoperationstatesv2",
	"samsungce.dustFilterAlarm",
	"samsungce.individualControlLock",
	"sec.diagnosticsInformation",
	"samsungce.selfCheck",
	"samsungce.washerOperatingState",
	"samsungce.dryerOperatingState",
	"samsungvd.soundFrom",
	"samsungce.errorAndAlarmState",
	"samsungce.cooktopFlexZone",
	"custom.userNotification",
	"samsungce.remoteManagementData",
	"samsungce.softwareVersion",
	"samsungce.countDownTimer",
	"samsungce.cooktopHeatingPower",
	"samsungce.surfaceResidualHeat",
	"samsungce.connectionState",
	"samsungce.hoodFanSpeed",
	"signalahead13665.dishwasherprogramsv2",
	"samsungce.detergentAutoReplenishment",
	"samsungce.softenerAutoReplenishment",
	"samsungce.waterReservoir",
	"samsungce.ovenDrainageRequirement",
	"signalahead13665.pauseresumev3",
	"signalahead13665.startstopprogramv3",
	"samsungvd.supportsFeatures",
	"samsungim.fixedFindNode",
	"samsungce.robotCleanerMapCleaningInfo",
	"samsungce.robotCleanerRelayCleaning",
	"samsungce.musicPlaylist",
	"samsungce.robotCleanerMapList",
	"samsungce.robotCleanerMotorFilter",
	"samsungce.robotCleanerPetCleaningSchedule",
	"samsungce.robotCleanerReservation",
	"samsungce.robotCleanerDustBag",
	"samsungce.robotCleanerWelcome",
	"samsungce.robotCleanerPetMonitor",
	"samsungce.robotCleanerAudioClip",
	"samsungce.soundDetectionSensitivity",
	"samsungce.robotCleanerPetMonitorReport",
	"samsungce.robotCleanerMonitoringAutomation",
	"samsungce.robotCleanerAvpRegistration",
	"samsungce.robotCleanerReservation",
	"hca.washerMode",
	"samsungce.toggleSwitch",
	"samsungce.ehsFsvSettings",
	"samsungce.ehsCycleData",
	"samsungce.ehsTemperatureReference",
	"samsungce.ehsThermostat",
	"samsungce.sacDisplayCondition",
	"samsungvd.thingStatus",
	"samsungvd.audioInputSource",
	"samsungvd.deviceCategory",
	"samsungvd.pictureMode",
	"samsungvd.lightControl",
	"samsungvd.soundMode",
	"samsungvd.thingStatus",
	"sec.wifiConfiguration",
        "abateachieve62503.statelessPowerOff",
        "abateachieve62503.statelessPowerOn",
        "abateachieve62503.statelessTemperatureDown",
        "abateachieve62503.statelessTemperatureUp",
        "abateachieve62503.statelessFanspeedIncrease",
        "abateachieve62503.statelessFanspeedDecrease",
	"abateachieve62503.statelessAudioMute",
	"abateachieve62503.statelessAudioVolumeDown",
	"abateachieve62503.statelessAudioVolumeUp",
	"abateachieve62503.statelessChannelDown",
	"abateachieve62503.statelessChannelUp",
	"absoluteweather46907.languageSupport",
	"absoluteweather46907.lock",
	"absoluteweather46907.lockstaterelease",
	"amberpiano10217.bindingInfo",
	"amberpiano10217.cluster",
	"amberpiano10217.controllerStatus",
	"amberpiano10217.detectionInterval",
	"amberpiano10217.deviceEui",
	"amberpiano10217.deviceinfo",
	"amberpiano10217.groupAdd",
	"amberpiano10217.groupInfo",
	"amberpiano10217.groupRemove",
	"amberpiano10217.groupRemoveAll",
	"amberpiano10217.monitoredApproachDistance",
	"amberpiano10217.object",
	"amberpiano10217.presenceDetectionStatus",
	"amberpiano10217.sensorDetectionSensitivity",
	"amberpiano10217.sensorMonitoringMode",
	"amberpiano10217.virtualThingType",
	"custom.ocfResourceVersion",
	"eventflute36860.defaultLevelLocal",
	"eventflute36860.ledBarSwitchOff",
	"eventflute36860.ledBarSwitchOn",
	"eventflute36860.localControl",
	"eventflute36860.log",
	"eventflute36860.notificationAll",
	"eventflute36860.notificationLzw31sn",
	"eventflute36860.notificationSingle",
	"eventflute36860.remoteControl",
	"hca.dryerMode",
	"legendabsolute60149.actionbutton2",
	"legendabsolute60149.atmPressureRateChange",
	"legendabsolute60149.atmosPressure",
	"legendabsolute60149.bellSounds",
	"legendabsolute60149.circadian",
	"legendabsolute60149.colorChangeMode1",
	"legendabsolute60149.colorChangeTimer",
	"legendabsolute60149.colorChanging",
	"legendabsolute60149.colorTemperatureSteps",
	"legendabsolute60149.commandClass",
	"legendabsolute60149.createDevice",
	"legendabsolute60149.createDevice2",
	"legendabsolute60149.currentLoop",
	"legendabsolute60149.currentTimePeriod",
	"legendabsolute60149.currentTwilight",
	"legendabsolute60149.dayLength",
	"legendabsolute60149.deviceAssociationType",
	"legendabsolute60149.deviceInfo",
	"legendabsolute60149.deviceName",
	"legendabsolute60149.driverVersion1",
	"legendabsolute60149.effectsSetCommand",
	"legendabsolute60149.energyReset1",
	"legendabsolute60149.evenOddDay",
	"legendabsolute60149.executeRuleNumber",
	"legendabsolute60149.fanCyclicMode",
	"legendabsolute60149.fanNextChange",
	"legendabsolute60149.forcedOnLevel",
	"legendabsolute60149.getGroups",
	"legendabsolute60149.groupCommandOption",
	"legendabsolute60149.groupNumber",
	"legendabsolute60149.hueSteps",
	"legendabsolute60149.humidityCondition",
	"legendabsolute60149.humidityTarget",
	"legendabsolute60149.infoPanel",
	"legendabsolute60149.levelSteps",
	"legendabsolute60149.localDate",
	"legendabsolute60149.localDateOne",
	"legendabsolute60149.localDateTwo1",
	"legendabsolute60149.localDay",
	"legendabsolute60149.localDayTwo",
	"legendabsolute60149.localHour",
	"legendabsolute60149.localHourOffset",
	"legendabsolute60149.localHourTwo",
	"legendabsolute60149.localMonth",
	"legendabsolute60149.localMonthDayOne",
	"legendabsolute60149.localMonthDayTwo",
	"legendabsolute60149.localMonthTwo",
	"legendabsolute60149.localWeekDay",
	"legendabsolute60149.localYear",
	"legendabsolute60149.loopsNumber",
	"legendabsolute60149.manufacturer",
	"legendabsolute60149.mirrorGroupFunction",
	"legendabsolute60149.mirrorIn",
	"legendabsolute60149.mirrorOut",
	"legendabsolute60149.motionSensorEnable",
	"legendabsolute60149.nodeEndPoint",
	"legendabsolute60149.nodeToWriteHex",
	"legendabsolute60149.parameterStart",
	"legendabsolute60149.parameterend",
	"legendabsolute60149.productId",
	"legendabsolute60149.productType",
	"legendabsolute60149.progressiveOff1",
	"legendabsolute60149.progressiveOn1",
	"legendabsolute60149.randomMaximumTimer",
	"legendabsolute60149.randomMinimumTimer",
	"legendabsolute60149.randomNextStep",
	"legendabsolute60149.randomNextStep2",
	"legendabsolute60149.randomOnOff1",
	"legendabsolute60149.randomOnOff2",
	"legendabsolute60149.resetbutton",
	"legendabsolute60149.signalMetrics",
	"legendabsolute60149.sirenOrBellActive",
	"legendabsolute60149.sirenSounds",
	"legendabsolute60149.sunAzimuthAngle",
	"legendabsolute60149.sunElevationAngle",
	"legendabsolute60149.sunRise",
	"legendabsolute60149.sunRiseOffset1",
	"legendabsolute60149.sunSet",
	"legendabsolute60149.sunSetOffset1",
	"legendabsolute60149.switchAllOnOff1",
	"legendabsolute60149.tempCondition2",
	"legendabsolute60149.tempTarget",
	"legendabsolute60149.thermostatLocked",
	"legendabsolute60149.timerNextChange",
	"legendabsolute60149.timerSeconds",
	"legendabsolute60149.timerType",
	"mirrorhappy40050.copperWaterMeter",
	"musicahead43206.powermode",
	"musicahead43206.snooze",
	"musicahead43206.stage",
	"orangebrook39927.hueAlerts",
	"orangebrook39927.hueBridge",
	"orangebrook39927.hueDiscovery",
	"orangebrook39927.hueGeofence",
	"orangebrook39927.hueGroup",
	"orangebrook39927.virtualFactory",
	"orangebrook39927.virtualInventory",
	"partyvoice23922.add2",
	"partyvoice23922.amperage",
	"partyvoice23922.apiwebrequest",
	"partyvoice23922.barometer2",
	"partyvoice23922.castmediacontrol",
	"partyvoice23922.closeduration",
	"partyvoice23922.cloudcover",
	"partyvoice23922.count",
	"partyvoice23922.createanother",
	"partyvoice23922.createdev8",
	"partyvoice23922.createhttpdev2b",
	"partyvoice23922.createmqttdev9",
	"partyvoice23922.createqty",
	"partyvoice23922.duration2",
	"partyvoice23922.errorsensor",
	"partyvoice23922.errorstatus",
	"partyvoice23922.errorstatuscv",
	"partyvoice23922.httpcode",
	"partyvoice23922.httpresponse",
	"partyvoice23922.infotable",
	"partyvoice23922.inputpercent",
	"partyvoice23922.inputstate",
	"partyvoice23922.inventory8",
	"partyvoice23922.keynumvalue",
	"partyvoice23922.keyvalue2",
	"partyvoice23922.location",
	"partyvoice23922.mediasubtitle",
	"partyvoice23922.mediatitle",
	"partyvoice23922.mqttpublish",
	"partyvoice23922.nameinput",
	"partyvoice23922.onvifinfo",
	"partyvoice23922.onvifstatus",
	"partyvoice23922.openduration",
	"partyvoice23922.powerfactor2",
	"partyvoice23922.precipprob",
	"partyvoice23922.preciprate",
	"partyvoice23922.reactivepower",
	"partyvoice23922.refresh",
	"partyvoice23922.resetalt",
	"partyvoice23922.resetselect",
	"partyvoice23922.rokucurrentapp",
	"partyvoice23922.rokukeys2",
	"partyvoice23922.rokumediastatus",
	"partyvoice23922.rokupower",
	"partyvoice23922.rokutvkeys2",
	"partyvoice23922.setilluminance",
	"partyvoice23922.shadepause",
	"partyvoice23922.shellydevs4",
	"partyvoice23922.statefield2",
	"partyvoice23922.status",
	"partyvoice23922.subtract2",
	"partyvoice23922.summary",
	"partyvoice23922.tempmax",
	"partyvoice23922.tempmin",
	"partyvoice23922.textfield",
	"partyvoice23922.topiclist",
	"partyvoice23922.tvchannel",
	"partyvoice23922.vhumidityset",
	"partyvoice23922.volumedown",
	"partyvoice23922.volumeup",
	"partyvoice23922.vtempset",
	"partyvoice23922.wattage4",
	"partyvoice23922.webrequest",
	"partyvoice23922.webrequestselect",
	"partyvoice23922.winddirdeg",
	"partyvoice23922.winddirection2",
	"partyvoice23922.windgust",
	"partyvoice23922.windspeed5",
	"partyvoice23922.wledeffectmode2",
	"platemusic11009.amperageMeasurement",
	"platemusic11009.associationGroupFour",
	"platemusic11009.associationGroupThree",
	"platemusic11009.associationGroupTwo",
	"platemusic11009.basicSetAssociationGroup",
	"platemusic11009.deviceNetworkId",
	"platemusic11009.firmware",
	"platemusic11009.hsLedMode",
	"platemusic11009.hsNormalLedColor",
	"platemusic11009.hsStatusLedBlinkingColor",
	"platemusic11009.hsStatusLedBlinkingFreq",
	"platemusic11009.hsStatusLedFiveColor",
	"platemusic11009.hsStatusLedFourColor",
	"platemusic11009.hsStatusLedOneColor",
	"platemusic11009.hsStatusLedSevenColor",
	"platemusic11009.hsStatusLedSixColor",
	"platemusic11009.hsStatusLedThreeColor",
	"platemusic11009.hsStatusLedTwoColor",
	"platemusic11009.humidityAlarm",
	"platemusic11009.syncStatus",
	"platemusic11009.temperatureHumiditySensor",
	"platemusic11009.zoozLedBrightness",
	"platemusic11009.zoozLedColor",
	"platemusic11009.zoozLedColor2",
	"platemusic11009.zoozLedMode",
	"platinummassive43262.autoLock",
	"platinummassive43262.homeButton",
	"platinummassive43262.jascoDefaultLevel",
	"platinummassive43262.jascoLightSensing",
	"platinummassive43262.jascoMotionSensitivity",
	"platinummassive43262.jascoOperationMode",
	"platinummassive43262.jascoTimeoutDuration",
	"platinummassive43262.keypadBeep",
	"platinummassive43262.lockAndLeave",
	"platinummassive43262.onkyoInputSource",
	"platinummassive43262.onkyoRawCommand",
	"platinummassive43262.pictureMute",
	"platinummassive43262.schlageInteriorButton",
	"platinummassive43262.schlageLockAlarm",
	"platinummassive43262.statusMessage",
	"platinummassive43262.tvChannel",
	"platinummassive43262.unlockCodeName",
	"platinummassive43262.vacationMode",
	"rboyapps.lockAudio",
	"rboyapps.lockAutolock",
	"rboyapps.lockExtended",
	"rboyapps.lockKeypad",
	"rboyapps.lockOneTouchLock",
	"rboyapps.lockTamper",
	"rboyapps.lockTamperSensitivity",
	"rivertalent14263.adaptiveEnergyUsageState",
	"rivertalent14263.batchGasConsumptionReport",
	"rivertalent14263.batchPowerConsumptionReport",
	"rivertalent14263.energyMeterProperties",
	"rivertalent14263.gasConsumptionReport",
	"safe.panicButton",
	"safe.users",
	"samsungce.absenceDetection",
	"samsungce.accessibility",
	"samsungce.activationState",
	"samsungce.aiMotionWind",
	"samsungce.aiPreciseCooling",
	"samsungce.airConditionerAirFlowDirection",
	"samsungce.airConditionerAudioFeedback",
	"samsungce.airConditionerDisplay",
	"samsungce.airConditionerLighting",
	"samsungce.airPurifierLighting",
	"samsungce.airQualityHealthConcern",
	"samsungce.alwaysOnSensing",
	"samsungce.audioMode",
	"samsungce.audioMute",
	"samsungce.audioOutput",
	"samsungce.audioVolumeLevel",
	"samsungce.autoDoorControl",
	"samsungce.autoDoorRelease",
	"samsungce.autoFillPitcher",
	"samsungce.autoOpenDoor",
	"samsungce.autoVentilation",
	"samsungce.bixbyAdvancedSettings",
	"samsungce.bixbyDebug",
	"samsungce.bixbyPlaylist",
	"samsungce.bixbyPrivacyPermissionManagement",
	"samsungce.bixbySettings",
	"samsungce.bladeFilter",
	"samsungce.burnerInfo",
	"samsungce.buttonDisplayCondition",
	"samsungce.cameraStreaming",
	"samsungce.cleanStationStickStatus",
	"samsungce.cleanStationUvCleaning",
	"samsungce.clothingExtraCare",
	"samsungce.coffeeBrewingRecipe",
	"samsungce.colorPreset",
	"samsungce.colorTemperature",
	"samsungce.consumedEnergy",
	"samsungce.cookRecipe",
	"samsungce.cooktopBurnerMode",
	"samsungce.cooktopCookRecipe",
	"samsungce.cooktopPanDetection",
	"samsungce.curdMakerMode",
	"samsungce.ddmsMode",
	"samsungce.defrostDelay",
	"samsungce.dehumidifierBeep",
	"samsungce.dehumidifierDisplay",
	"samsungce.dehumidifierMode",
	"samsungce.detergentOrder",
	"samsungce.deviceApplicationsAndSettings",
	"samsungce.deviceConfiguration",
	"samsungce.dishwasherJobState",
	"samsungce.dishwasherOperation",
	"samsungce.dishwasherWashingCourse",
	"samsungce.dishwasherWashingCourseDetails",
	"samsungce.dishwasherWashingOptions",
	"samsungce.doNotDisturb",
	"samsungce.doorAlarm",
	"samsungce.drainFilter",
	"samsungce.driverState",
	"samsungce.drumSelfCleaning",
	"samsungce.dryerDelayEnd",
	"samsungce.dryerFreezePrevent",
	"samsungce.dryerLabelScanCyclePreset",
	"samsungce.ehsBoosterHeater",
	"samsungce.ehsDefrostMode",
	"samsungce.ehsDiverterValve",
	"samsungce.energyManagement",
	"samsungce.energyPlanner",
	"samsungce.flexibleAutoDispenseDetergent",
	"samsungce.foodDefrost",
	"samsungce.freezerConvertMode",
	"samsungce.fridgeFoodList",
	"samsungce.fridgeIcemakerInfo",
	"samsungce.fridgeIcemakerOperatingState",
	"samsungce.fridgeInteriorLighting",
	"samsungce.fridgeVacationMode",
	"samsungce.fridgeWelcomeLighting",
	"samsungce.fridgeZoneInfo",
	"samsungce.hoodFilter",
	"samsungce.hoodLampAutomation",
	"samsungce.hybridPreciseCooling",
	"samsungce.icemakerNightMode",
	"samsungce.kimchiLabelScanMode",
	"samsungce.kimchiRefrigeratorOperatingState",
	"samsungce.kitchenDeviceIdentification",
	"samsungce.maintenanceMode",
	"samsungce.meatAging",
	"samsungce.microfiberFilterOperatingState",
	"samsungce.microfiberFilterSettings",
	"samsungce.microfiberFilterStatus",
	"samsungce.microphoneSettings",
	"samsungce.microwavePower",
	"samsungce.notification",
	"samsungce.openAutomatedDemandResponse2",
	"samsungce.operationOrigin",
	"samsungce.powerConsumptionRecord",
	"samsungce.powerSavingWhileAway",
	"samsungce.rechargeableBattery",
	"samsungce.refresh",
	"samsungce.relativeHumidityLevel",
	"samsungce.robotCleanerCleaningType",
	"samsungce.robotCleanerDrivingMode",
	"samsungce.robotCleanerFeatureVisibility",
	"samsungce.robotCleanerGuidedPatrol",
	"samsungce.robotCleanerMapAreaInfo",
	"samsungce.robotCleanerMapMetadata",
	"samsungce.robotCleanerPatrol",
	"samsungce.robotCleanerSafetyPatrol",
	"samsungce.robotCleanerSystemSoundMode",
	"samsungce.robotCleanerWaterSprayLevel",
	"samsungce.runestoneHomeContext",
	"samsungce.sabbathMode",
	"samsungce.scaleSettings",
	"samsungce.sendContents",
	"samsungce.sensingOnSuspendMode",
	"samsungce.silentAction",
	"samsungce.sleepDataInteroperation",
	"samsungce.soundTheme",
	"samsungce.statefulLamp",
	"samsungce.steamClosetAutoCycleLink",
	"samsungce.steamClosetCycle",
	"samsungce.steamClosetCyclePreset",
	"samsungce.steamClosetDelayEnd",
	"samsungce.steamClosetKeepFreshMode",
	"samsungce.steamClosetSanitizeMode",
	"samsungce.stickCleanerDustBag",
	"samsungce.stickCleanerDustbinStatus",
	"samsungce.stickCleanerStatus",
	"samsungce.stickCleanerStickStatus",
	"samsungce.switch",
	"samsungce.systemAirConditionerReservation",
	"samsungce.temperatureSetting",
	"samsungce.timeZone",
	"samsungce.uvDeodorizing",
	"samsungce.voiceStyle",
	"samsungce.washerLabelScanCyclePreset",
	"samsungce.waterDispenser",
	"samsungce.waterPurifierColdWaterLock",
	"samsungce.waterPurifierHotWaterLock",
	"samsungce.waterPurifierMedicationMode",
	"samsungce.waterPurifierOperatingState",
	"samsungce.waterSterilizationOperatingState",
	"samsungce.waterSterilizationSchedule",
	"samsungce.weightMeasurement",
	"samsungce.weightMeasurementCalibration",
	"samsungce.welcomeHumidity",
	"samsungce.wifiKitSubDevices",
	"samsungim.announcement",
	"samsungim.bixbyContent",
	"samsungim.chargerFirmware",
	"samsungim.chargingStatus",
	"samsungim.devicestatus",
	"samsungim.findNode",
	"samsungim.findNodeGeolocation",
	"samsungim.firmwareAutoUpdate",
	"samsungim.firmwareServer",
	"samsungim.hubOnboarding",
	"samsungim.hueSyncMode",
	"samsungim.ledNotification",
	"samsungim.nearbyDetection",
	"samsungim.networkAudioGroupInfo",
	"samsungim.networkAudioMode",
	"samsungim.networkAudioTrackData",
	"samsungim.requestInvitation",
	"samsungim.ringMobile",
	"samsungim.samsungaccount",
	"samsungim.selfTest",
	"samsungim.sthubeui",
	"samsungim.wifi",
	"samsungvd.aiAction",
	"samsungvd.art",
	"samsungvd.audioGroupInfo",
	"samsungvd.audioSoundMode",
	"samsungvd.homeApp",
	"samsungvd.launchService",
	"samsungvd.multiview",
	"samsungvd.refresh",
	"samsungvd.remoteControl",
	"samsungvd.soundDetection",
	"samsungvd.tvChannel",
	"sec.appliedHubGroupMemberState",
	"sec.calmConnectionCare",
	"sec.deviceConnectionState",
	"sec.networkConfiguration",
	"sec.smartthingsHub",
	"signalahead13665.coffeemakerprogramsv2",
	"signalahead13665.dryerprogramsv2",
	"signalahead13665.washerprogramsv2",
	"stse.cubeAction",
	"stse.cubeFace",
	"stse.deviceMode",
	"stse.invisibleCapabilities",
	"stsolutions.demandResponseMode",
	"stsolutions.demandResponseStatus",
	"stsolutions.message",
	"stus.softwareGeneration",
	"synthetic.lightingEffectCircadian",
	"synthetic.lightingEffectFade",
	"valleyboard16460.debug",
	"valleyboard16460.httprequestpath",
	"valleyboard16460.info",
	"watchdigit58804.actualfanspeed",
	"watchdigit58804.automode",
	"watchdigit58804.errorstring",
	"watchdigit58804.filterchangeneeded",
	"watchdigit58804.outdoorunitdefrosting",
	"watchdigit58804.standbymode",
	"watchdigit58804.systempreheating",
	"watchdigit58804.thermostatfansetting",
	"watchforge35799.averagePower",
	"watchforge35799.dailyCost",
	"watchforge35799.dailyEnergy",
	"watchforge35799.eyedroLicense",
	"watchforge35799.manual",
	"watchforge35799.monthlyCost",
	"watchforge35799.monthlyEnergy",
	"watchforge35799.refreshRate",
	"watchpanel55613.lccthermostat",
	"watchpanel55613.tccthermostat"
);

/** création du dossier qui va contenir les fichiers capabilities **/
$scenario->setLog("# Création du dossier " . $tmp_dir);
if (!is_dir($tmp_dir)) {
	mkdir($tmp_dir);
	$scenario->setLog("# Dossier créé " . $tmp_dir);
}

/** vidage du fichier README.md **/
//file_put_contents($tmp_dir . "/" . "README.md", "");
$scenario->setLog("# Création du fichier " . $tmp_dir . "/" . "README.md");

/** Envoi de la requête
 * et récupération du json de toutes les capabilities du compte
 **/
$result = sendRequest($url_capabilities, $token);

/** Décodage en tableau du json récupéré **/
$toto = json_decode($result, true);

/** Pour chaque capability du compte, récupération de son json capability et presentation si existe
 * et mise sous tableau markdown pour poster sur github
 **/
foreach ($toto['items'] as $capa) {

	//if ($i >= 0) continue; //limite à 3 pour les tests

	/** Construction de l'url générale de chaque capa **/
	$url_capability = $url_capabilities . '/' . $capa['id'] . '/' . $capa['version'];
	/** Envoi de la requête **/
	$resultCapa = sendRequest($url_capability, $token);
	/** Décodage en tableau du json récupéré **/
	$arrayCapa = json_decode($resultCapa, true);
	if (!is_array($arrayCapa['error'])) {
		$scenario->setLog("# Création du fichier de config " . $capa['id'] . ".json");
		createPrettyJson($capa['id'], $arrayCapa);
	}

	/** Construction de l'url de présentation de chaque capa **/
	$url_presentation = $url_capabilities . '/' . $capa['id'] . '/' . $capa['version'] . "/presentation";
	/** Envoi de la requête **/
	$resultPres = sendRequest($url_presentation, $token);
	/** Décodage en tableau du json récupéré **/
	$arrayPres = json_decode($resultPres, true);
	if (!is_array($arrayPres['error'])) {
		$scenario->setLog("# Création du fichier de config " . $capa['id'] . "Presentation.json");
		createPrettyJson($capa['id'] . "Presentation", $arrayPres);
		$pres = true;
	}
	else {
		$scenario->setLog($capa['id'] . "Presentation" . " n'existe pas.");
		$pres = false;
	}
    /** Si traduction existe **/
	if (is_file($tmp_dir . "/" . $capa['id'] . '.i18n.fr.json')) {
        $i18n = 'fr';
	} elseif (is_file($tmp_dir . "/" . $capa['id'] . '.i18n.en.json')) {
        $i18n = 'en';
	} else {
        $i18n = false;
    }

	/** Indiquer si le fichier json de capability est présent dans le plugin SmartThings **/
	if (!checkIfCapabilityExists($capa['id'])) {
		$scenario->setLog($capa['id'] . " n'existe pas.");
	}

	/** création du markdown dans un fichier README.md **/
	$eachMd = printMarkdown($i, $arrayCapa['name'], $capa['id'], $capa['version'], $capa['status'], $pres, $i18n);
	$current = file_get_contents($tmp_dir . "/" . "README.md");
	file_put_contents($tmp_dir . "/" . "README.md", $current . $eachMd);

	$i++;
}

/** Pour chaque capability custom, récupération de son json capability et presentation si existe
 * et mise sous tableau markdown pour poster sur github
 **/
foreach ($customAdded as $custom) {

	$i = 2;
	$capa['id'] = $custom;
	$capa['version'] = "1";
	$capa['status'] = "proposed";

	/** Construction de l'url générale de chaque capa **/
	$url_capability = $url_capabilities . '/' . $capa['id'] . '/' . $capa['version'];
	/** Envoi de la requête **/
	$resultCapa = sendRequest($url_capability, $token);
	/** Décodage en tableau du json récupéré **/
	$arrayCapa = json_decode($resultCapa, true);
	if (!is_array($arrayCapa['error'])) {
		$scenario->setLog("# Création du fichier de config " . $capa['id'] . ".json");
		createPrettyJson($capa['id'], $arrayCapa);
	}

	/** Construction de l'url de présentation de chaque capa **/
	$url_presentation = $url_capabilities . '/' . $capa['id'] . '/' . $capa['version'] . "/presentation";
	/** Envoi de la requête **/
	$resultPres = sendRequest($url_presentation, $token);
	/** Décodage en tableau du json récupéré **/
	$arrayPres = json_decode($resultPres, true);
	if (!is_array($arrayPres['error'])) {
		$scenario->setLog("# Création du fichier de config " . $capa['id'] . "Presentation.json");
		createPrettyJson($capa['id'] . "Presentation", $arrayPres);
		$pres = true;
	}
	else {
		$scenario->setLog($capa['id'] . "Presentation" . " n'existe pas.");
		$pres = false;
	}

    /** Si traduction existe **/
	if (is_file($tmp_dir . "/" . $capa['id'] . '.i18n.fr.json')) {
        $i18n = 'fr';
	} elseif (is_file($tmp_dir . "/" . $capa['id'] . '.i18n.en.json')) {
        $i18n = 'en';
	} else {
        $i18n = false;
    }

	/** Indiquer si le fichier json de capability est présent dans le plugin SmartThings **/
	if (!checkIfCapabilityExists($capa['id'])) {
		$scenario->setLog($capa['id'] . " n'existe pas.");
	}

	/** création du markdown dans un fichier README.md **/
	$eachMd = printMarkdown($i, $arrayCapa['name'], $capa['id'], $capa['version'], $capa['status'], $pres, $i18n);
	$current = file_get_contents($tmp_dir . "/" . "README.md");
	file_put_contents($tmp_dir . "/" . "README.md", $current . $eachMd);

	$i++;
}

/** DEBUT DE DECLARATION DES METHODES **/

/** méthode d'envoi des requêtes **/
function sendRequest($url, $bearer) {

	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => $url,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
		CURLOPT_HTTPHEADER => array(
			'Accept-Language: fr',
			'Content-Type: application/json',
			'Authorization: Bearer ' . $bearer
		) ,
	));
	$response = curl_exec($curl);
	curl_close($curl);
	return $response;
}

/** méthode de vérification du fichier capability.json **/
function checkIfCapabilityExists($capability) {

	$dir_capabilities = dirname(__FILE__) . '/../../plugins/smartthings/3rdparty/capabilities';
	if (is_file($dir_capabilities . "/" . $capability . '.json')) {
		return true;
	}
	else {
		return false;
	}
}

/** méthode de création du markdown **/
function printMarkdown($first, $name, $id, $version, $status, $pres, $i18n = false) {

	$pres = ($pres) ? "[json](./json/" . $id . "Presentation.json)" : "";
	$i18n = ($i18n) ? "[json](./json/" . $id . ".i18n." . $i18n . ".json)" : "";
	$md = "";
	if (!$first) {
		$md .= "## SmartThings Capabilities\n";
		$md .= "#### Last Update: " . date("Y-m-d") . "\n";
		$md .= "#### Edited by Flobul for Jeedom solution\n\n";

		$md .= "* [SmartThings Reference](https://smartthings.developer.samsung.com/docs/api-ref/capabilities.html)\n";
		$md .= "* [SmartThings API](https://smartthings.developer.samsung.com/docs/api-ref/st-api.html#tag/capabilities)\n";
		$md .= "* [SmartThings CLI](https://github.com/SmartThingsCommunity/smartthings-cli)\n";
		$md .= "* [Create Personal Access Token](https://account.smartthings.com/tokens)\n";
		$md .= "* [Plugin Documentation](https://flobul-domotique.fr/documentation-du-plugin-smartthings-pour-jeedom/)\n";
		$md .= "* [Plugin Jeedom Market](https://market.jeedom.com/index.php?v=d&p=market_display&id=4099)\n\n";

		$md .= "| Capability | Version | Status | Capability Presentation | Translation i18n \n";
		$md .= "| ---- | ---- | ---- | ---- | ---- |\n";
	}
	$md .= "| [" . $name . "](./json/" . $id . ".json) | " . $version . " | " . $status . " | " . $pres . " | " . $i18n . " | \n";
	return $md;
}

/** méthode pour afficher le json de façon lisible
 * et l'envoyer dans un fichier
 **/
function createPrettyJson($capaId, $var) {

	global $tmp_dir;
	$pretty = json_encode($var, JSON_PRETTY_PRINT);
	file_put_contents($tmp_dir . "/" . $capaId . ".json", $pretty);
}
