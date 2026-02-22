(function ($) {
  const $tbody = $('#cavinx-auth-layers-body');
  if (!$tbody.length) {
    return;
  }

  const $stage = $('#cavinx-auth-layers-stage');
  const $stageRulerX = $('#cavinx-auth-stage-ruler-x');
  const $stageRulerY = $('#cavinx-auth-stage-ruler-y');
  const $stageRulerFrame = $('.cavinx-auth-stage-ruler-frame').first();
  const $stageRulerViewport = $('.cavinx-auth-stage-ruler-viewport').first();
  const $stageCanvasWrap = $('.cavinx-auth-stage-canvas-wrap').first();
  const $layerList = $('#cavinx-auth-layer-list');
  const $timeline = $('#cavinx-auth-timeline');
  const $inspectorFields = $('#cavinx-auth-inspector-fields');
  const $inspectorEmpty = $('#cavinx-auth-inspector-empty');
  const $stageWidth = $('#cavinx-auth-stage-width');
  const $stageHeight = $('#cavinx-auth-stage-height');
  const $stageSizeLabel = $('#cavinx-auth-stage-size-label');
  const $pluginWrapper = $('.cavinx-auth-layers-wrap').first();
  const $builderShell = $('.cavinx-auth-builder-shell').first();
  const $deviceButtons = $('.cavinx-auth-device-btn');
  const $orientationButton = $('#cavinx-auth-device-orientation');
  const $sizePreset = $('#cavinx-auth-size-preset');
  const $fullscreenButton = $('#cavinx-auth-toggle-fullscreen');
  const $browserFullscreenButton = $('#cavinx-auth-toggle-browser-fullscreen');
  const $zoomOutButton = $('#cavinx-auth-zoom-out');
  const $zoomInButton = $('#cavinx-auth-zoom-in');
  const $zoomFitButton = $('#cavinx-auth-zoom-fit');
  const $zoomInput = $('#cavinx-auth-zoom-input');
  const $zoomRange = $('#cavinx-auth-zoom-range');
  const $quickTools = $('#cavinx-auth-quicktools');
  const $quickToolsToggle = $('#cavinx-auth-quicktools-toggle');
  const $quickToolsMenu = $('#cavinx-auth-quicktools-menu');
  const $slides = $('#cavinx-auth-slides');
  const $slidesToggle = $('#cavinx-auth-slides-toggle');
  const $slidesMenu = $('#cavinx-auth-slides-menu');
  const $slideGrid = $('#cavinx-auth-slide-grid');
  const $slideStatus = $('#cavinx-auth-slide-status');
  const $slideAdd = $('#cavinx-auth-slide-add');
  const $slideExport = $('#cavinx-auth-slide-export');
  const $slideImport = $('#cavinx-auth-slide-import');
  const $slideImportFile = $('#cavinx-auth-slide-import-file');
  const $sceneColorMode = $('#cavinx-auth-scene-color-mode');
  const $sceneColorPicker = $('#cavinx-auth-scene-color-picker');
  const $sceneColorHex = $('#cavinx-auth-scene-color-hex');
  const $sceneColorR = $('#cavinx-auth-scene-color-r');
  const $sceneColorG = $('#cavinx-auth-scene-color-g');
  const $sceneColorB = $('#cavinx-auth-scene-color-b');
  const $sceneColorC = $('#cavinx-auth-scene-color-c');
  const $sceneColorM = $('#cavinx-auth-scene-color-m');
  const $sceneColorY = $('#cavinx-auth-scene-color-y');
  const $sceneColorK = $('#cavinx-auth-scene-color-k');
  const $sceneColorRgbHidden = $('#cavinx-auth-scene-color-rgb-hidden');
  const $sceneColorCmykHidden = $('#cavinx-auth-scene-color-cmyk-hidden');
  const $sceneColorGroups = $('.cavinx-auth-scene-color-group');
  const $sceneLayoutMode = $('#cavinx-auth-layout-mode');
  const $sceneLayoutOffsetTop = $('#cavinx-auth-layout-offset-top');
  const $sceneLayoutOffsetRight = $('#cavinx-auth-layout-offset-right');
  const $sceneLayoutOffsetBottom = $('#cavinx-auth-layout-offset-bottom');
  const $sceneLayoutOffsetLeft = $('#cavinx-auth-layout-offset-left');
  const $sceneLayoutZIndex = $('#cavinx-auth-layout-z-index');
  const $layerTypes = $('#cavinx-auth-layer-types');
  const $layerTypesToggle = $('#cavinx-auth-layer-types-toggle');
  const $layerTypesMenu = $('#cavinx-auth-layer-types-menu');
  const $projects = $('#cavinx-auth-projects');
  const $projectsToggle = $('#cavinx-auth-projects-toggle');
  const $projectsMenu = $('#cavinx-auth-projects-menu');
  const $projectSearch = $('#cavinx-auth-project-search');
  const $projectList = $('#cavinx-auth-project-list');
  const $projectName = $('#cavinx-auth-project-name');
  const $projectStatus = $('#cavinx-auth-project-status');
  const $projectLoad = $('#cavinx-auth-project-load');
  const $projectSave = $('#cavinx-auth-project-save');
  const $projectDelete = $('#cavinx-auth-project-delete');
  const $projectExport = $('#cavinx-auth-project-export');
  const $projectImport = $('#cavinx-auth-project-import');
  const $projectImportFile = $('#cavinx-auth-project-import-file');
  const $advancedTableDetails = $('.cavinx-auth-advanced-table').first();
  const $renameModal = $('#cavinx-auth-rename-modal');
  const $renameInput = $('#cavinx-auth-rename-input');
  const $renameSave = $('#cavinx-auth-rename-save');
  const $renameCancel = $('#cavinx-auth-rename-cancel');
  const $contextMenuRoot = $('#cavinx-auth-context-menu');
  const $contextMenuLayer = $contextMenuRoot.find('.cavinx-auth-context-menu__menu[data-menu="layer"]');
  const $contextMenuScene = $contextMenuRoot.find('.cavinx-auth-context-menu__menu[data-menu="scene"]');

  const rowTemplate = $('#tmpl-cavinx-auth-layer-row').html() || '';
  const adminCfg = window.cavinxAuthPortalAdmin || {};
  const uploadsBaseUrl = (adminCfg.uploadsBaseUrl || '').toString().replace(/\/+$/, '');
  const homeUrl = (adminCfg.homeUrl || '').toString().replace(/\/+$/, '');
  const pluginVersion = (adminCfg.pluginVersion || '').toString();
  const ajaxUrl = (adminCfg.ajaxUrl || window.ajaxurl || '').toString();
  const importZipAction = (adminCfg.importZipAction || 'cavinx_auth_import_slider_zip').toString();
  const importZipNonce = (adminCfg.importZipNonce || '').toString();
  const projectsSaveAction = (adminCfg.projectsSaveAction || 'cavinx_auth_save_projects').toString();
  const projectsSyncNonce = (adminCfg.projectsSyncNonce || '').toString();
  const serverSeedProjects = Array.isArray(adminCfg.savedProjects) ? adminCfg.savedProjects : [];
  const LAYER_TYPES = [
    'text',
    'image',
    'button',
    'shape',
    'video',
    'audio',
    'icon-svg',
    'row',
    'group',
    'layer-library',
    'import-layer',
  ];
  const DEFAULT_LAYER_TYPE = 'image';

  const inspectorMap = {
    name: $('#cavinx-inspector-name'),
    image: $('#cavinx-inspector-image'),
    x: $('#cavinx-inspector-x'),
    y: $('#cavinx-inspector-y'),
    w: $('#cavinx-inspector-w'),
    z: $('#cavinx-inspector-z'),
    opacity: $('#cavinx-inspector-opacity'),
    range: $('#cavinx-inspector-range'),
    start: $('#cavinx-inspector-start'),
    duration: $('#cavinx-inspector-duration'),
    float: $('#cavinx-inspector-float'),
    hidden: $('#cavinx-inspector-hidden'),
    locked: $('#cavinx-inspector-locked'),
    anim_effect: $('#cavinx-inspector-anim-effect'),
    anim_direction: $('#cavinx-inspector-anim-direction'),
    anim_speed: $('#cavinx-inspector-anim-speed'),
    anim_easing: $('#cavinx-inspector-anim-easing'),
    anim_delay: $('#cavinx-inspector-anim-delay'),
    anim_duration: $('#cavinx-inspector-anim-duration'),
  };
  const $animBuilder = $('#cavinx-auth-anim-builder');
  const $animSignature = $('#cavinx-auth-anim-signature');

  let selectedLayerId = '';
  let inlineRenameLayerId = '';
  let inlineRenameTarget = 'list';
  let inlineRenameSlideId = '';
  let dragState = null;
  let syncingInspector = false;
  let snapEnabled = false;
  let animationClipboard = null;
  let layerClipboard = null;
  let contextMenuState = {
    menu: '',
    layerId: '',
    cursorX: 50,
    cursorY: 50,
    clientX: 0,
    clientY: 0,
  };
  let currentDevice = 'desktop';
  let currentOrientation = 'portrait';
  let pluginViewFullscreen = false;
  let browserFullscreenAutoLargeRestore = null;
  const initialViewMode = (function () {
    try {
      const params = new URLSearchParams(window.location.search || '');
      return (params.get('cavinx_view') || '').toString().toLowerCase();
    } catch (e) {
      return '';
    }
  })();
  const forcePluginFullViewOnLoad = initialViewMode === 'full';
  const initialModuleAction = (function () {
    try {
      const params = new URLSearchParams(window.location.search || '');
      return (params.get('cavinx_module_action') || '').toString().toLowerCase();
    } catch (e) {
      return '';
    }
  })();
  const initialDevice = ($deviceButtons.filter('.is-active').first().data('device') || '').toString();
  if (initialDevice === 'tablet' || initialDevice === 'mobile' || initialDevice === 'desktop') {
    currentDevice = initialDevice;
  }

  const devicePresets = {
    desktop: [
      { id: 'desktop_custom', label: 'Custom (W/H)', custom: true },
      { id: 'desktop_common_1366_768', label: 'Common 1366 x 768', w: 1366, h: 768 },
      { id: 'desktop_web_large_1920_1080', label: 'Web Large 1920 x 1080', w: 1920, h: 1080 },
      { id: 'desktop_web_1280_1024', label: 'Web 1280 x 1024', w: 1280, h: 1024 },
      { id: 'desktop_minimum_1024_768', label: 'Minimum 1024 x 768', w: 1024, h: 768 },
      { id: 'desktop_1280_800', label: '1280 x 800', w: 1280, h: 800 },
      { id: 'desktop_1440_900', label: '1440 x 900', w: 1440, h: 900 },
      { id: 'desktop_1600_900', label: '1600 x 900', w: 1600, h: 900 },
      { id: 'desktop_2560_1440', label: 'iMac 27 2560 x 1440', w: 2560, h: 1440 },
      { id: 'desktop_2880_1800', label: 'MacBook Pro 15 2880 x 1800', w: 2880, h: 1800 },
      { id: 'desktop_3840_2160', label: '4K 3840 x 2160', w: 3840, h: 2160 },
      { id: 'desktop_960_560', label: '960 x 560', w: 960, h: 560 },
      { id: 'desktop_800_600', label: '800 x 600', w: 800, h: 600 },
      { id: 'desktop_640_480', label: '640 x 480', w: 640, h: 480 },
    ],
    tablet: [
      { id: 'tablet_834_1112', label: 'Tablet 834 x 1112', w: 834, h: 1112 },
      { id: 'tablet_ipad_pro_11', label: 'iPad Pro 11 1668 x 2388', w: 1668, h: 2388 },
      { id: 'tablet_ipad_pro_129', label: 'iPad Pro 12.9 2048 x 2732', w: 2048, h: 2732 },
      { id: 'tablet_1024_1366', label: 'Tablet 1024 x 1366', w: 1024, h: 1366 },
    ],
    mobile: [
      { id: 'mobile_iphone_x', label: 'iPhone X 1125 x 2436', w: 1125, h: 2436 },
      { id: 'mobile_iphone_16_pro', label: 'iPhone 16/15/14 Pro 1179 x 2556', w: 1179, h: 2556 },
      { id: 'mobile_iphone_12_14', label: 'iPhone 12/13/14 1170 x 2532', w: 1170, h: 2532 },
      { id: 'mobile_iphone_15_pro_max', label: 'iPhone 15 Pro Max 1290 x 2796', w: 1290, h: 2796 },
      { id: 'mobile_iphone_14_plus', label: 'iPhone 14 Plus 1284 x 2778', w: 1284, h: 2778 },
      { id: 'mobile_iphone_11_pro_max', label: 'iPhone 11 Pro Max 1242 x 2688', w: 1242, h: 2688 },
    ],
  };

  const currentPresetByDevice = {
    desktop: 'desktop_custom',
    tablet: 'tablet_834_1112',
    mobile: 'mobile_iphone_x',
  };
  const TIMELINE_MAX_SECONDS = 5 * 60;
  const TIMELINE_FPS = 30;
  const TIMELINE_FRAME_SECONDS = 1 / TIMELINE_FPS;
  const TIMELINE_PIXELS_PER_SECOND = 30;
  const TIMELINE_LABEL_WIDTH = 220;
  const TIMELINE_ROW_GAP = 10;
  const TIMELINE_MIN_DURATION_SECONDS = TIMELINE_FRAME_SECONDS;
  const TIMELINE_DEFAULT_ACCENT = '#7e60b2';
  const TIMELINE_PLAYHEAD_FALLBACK = '#9db8f2';
  const TIMELINE_ACCENT_SWATCHES = [
    '#3B82F6',
    '#8B5CF6',
    '#14B8A6',
    '#F59E0B',
    '#F43F5E',
    '#EA580C',
    '#10B981',
    '#06B6D4',
    '#A78BFA',
  ];
  const STAGE_RULER_MINOR_STEP = 10;
  const STAGE_RULER_MID_STEP = 50;
  const STAGE_RULER_MAJOR_STEP = 100;
  const STAGE_WORKSPACE_MIN_UNITS = 5000;
  const STAGE_SNAP_STEP_X_PERCENT = 100 / 12;
  const STAGE_SNAP_STEP_Y_PERCENT = 100 / 8;
  const STAGE_ZOOM_MIN_PERCENT = 25;
  const STAGE_ZOOM_MAX_PERCENT = 300;
  const STAGE_ZOOM_STEP_PERCENT = 5;
  const SCENE_DEFAULT_COLOR = '#0b1022';
  const SCENE_DEFAULT_MODE = 'hex';
  const SCENE_DEFAULT_LAYOUT_MODE = 'standard';
  const SCENE_DEFAULT_LAYOUT_OFFSET = 0;
  const SCENE_DEFAULT_LAYOUT_Z_INDEX = 0;
  const PROJECT_STORAGE_KEY = 'cavinx_auth_visualizer_projects_v1';
  const PROJECT_MAX_ITEMS = 120;
  const ANIMATION_DEFAULTS = {
    effect: 'slide',
    direction: 'none',
    speed: 'normal',
    easing: 'ease-in-out',
    delay: '0ms',
    duration: '800ms',
  };
  const ANIMATION_CHOICES = {
    effect: ['slide', 'fade', 'zoom', 'rotate', 'blur', 'bounce'],
    direction: ['none', 't', 'b', 'l', 'r', 'tl', 'tr', 'bl', 'br'],
    speed: ['slow', 'normal', 'fast'],
    easing: ['linear', 'ease', 'ease-in', 'ease-out', 'ease-in-out'],
  };

  let timelinePlaybackRaf = 0;
  let timelinePlaying = false;
  let timelinePlayheadSeconds = 0;
  let timelineLastTickMs = 0;
  let timelineDragState = null;
  let stageZoomPercent = 100;
  let stageRenderScale = 1;
  let openTimelineAccentLayerId = '';
  let activeProjectId = '';
  let projectMemoryStore = [];
  let slidesState = [];
  let activeSlideId = '';
  let initialModuleActionHandled = false;

  function updateAdminChromeOffsets() {
    if (!document.body || !document.body.classList.contains('cavinx-auth-layers-admin')) {
      syncBuilderShellHeight();
      return;
    }

    const isNarrowViewport = window.matchMedia('(max-width: 782px)').matches;
    const menuEl = document.getElementById('adminmenuback') || document.getElementById('adminmenuwrap');
    const adminBarEl = document.getElementById('wpadminbar');

    let menuOffset = 0;
    if (!isNarrowViewport && menuEl) {
      const rect = menuEl.getBoundingClientRect();
      menuOffset = Math.max(0, Math.round(rect.width || menuEl.offsetWidth || 0));
    }

    let adminBarOffset = 0;
    if (adminBarEl) {
      const rect = adminBarEl.getBoundingClientRect();
      adminBarOffset = Math.max(0, Math.round(rect.height || adminBarEl.offsetHeight || 0));
    }

    document.body.style.setProperty('--cavinx-auth-admin-menu-offset', menuOffset + 'px');
    document.body.style.setProperty('--cavinx-auth-admin-bar-offset', adminBarOffset + 'px');
    syncBuilderShellHeight();
  }

  function syncPluginWrapperHeight() {
    if (!$pluginWrapper.length) {
      return;
    }

    const pluginWrapperEl = $pluginWrapper[0];
    const viewportHeight = window.innerHeight || document.documentElement.clientHeight || 0;
    const availableHeight = viewportHeight - pluginWrapperEl.getBoundingClientRect().top;
    const minHeight = 420;

    if (Number.isFinite(availableHeight)) {
      pluginWrapperEl.style.height = Math.max(minHeight, Math.floor(availableHeight)) + 'px';
    }
  }

  function syncBuilderShellHeight() {
    syncPluginWrapperHeight();

    const viewportHeight = window.innerHeight || document.documentElement.clientHeight || 0;
    const minHeight = 420;

    if (!$builderShell.length) {
      return;
    }

    const shellEl = $builderShell[0];
    const shellRect = shellEl.getBoundingClientRect();
    let shellAvailable = Math.floor(viewportHeight - shellRect.top);

    if (!Number.isFinite(shellAvailable)) {
      return;
    }

    shellAvailable = Math.max(minHeight, shellAvailable);
    shellEl.style.setProperty('--cavinx-auth-shell-height', shellAvailable + 'px');
  }

  function triggerEditorResizeSync() {
    updateAdminChromeOffsets();
    window.requestAnimationFrame(function () {
      $(window).trigger('resize');
    });
    window.setTimeout(function () {
      updateAdminChromeOffsets();
      $(window).trigger('resize');
    }, 220);
  }

  function closeQuickTools() {
    if (!$quickToolsToggle.length || !$quickToolsMenu.length) {
      return;
    }
    $quickToolsToggle.attr('aria-expanded', 'false');
    $quickToolsMenu.attr('hidden', 'hidden');
  }

  function openQuickTools() {
    if (!$quickToolsToggle.length || !$quickToolsMenu.length) {
      return;
    }
    closeLayerTypesMenu();
    closeSlidesMenu();
    closeProjectsMenu();
    $quickToolsToggle.attr('aria-expanded', 'true');
    $quickToolsMenu.removeAttr('hidden');
  }

  function toggleQuickTools() {
    if (!$quickToolsToggle.length || !$quickToolsMenu.length) {
      return;
    }
    const isOpen = $quickToolsToggle.attr('aria-expanded') === 'true';
    if (isOpen) {
      closeQuickTools();
    } else {
      openQuickTools();
    }
  }

  function isLayerTypesMenuOpen() {
    if (!$layerTypesToggle.length || !$layerTypesMenu.length) {
      return false;
    }
    return $layerTypesToggle.attr('aria-expanded') === 'true' && !$layerTypesMenu.is('[hidden]');
  }

  function closeLayerTypesMenu() {
    if (!$layerTypesToggle.length || !$layerTypesMenu.length) {
      return;
    }
    $layerTypesToggle.attr('aria-expanded', 'false');
    $layerTypesMenu.attr('hidden', 'hidden');
  }

  function openLayerTypesMenu() {
    if (!$layerTypesToggle.length || !$layerTypesMenu.length) {
      return;
    }
    closeQuickTools();
    closeSlidesMenu();
    closeProjectsMenu();
    $layerTypesToggle.attr('aria-expanded', 'true');
    $layerTypesMenu.removeAttr('hidden');
  }

  function toggleLayerTypesMenu() {
    if (isLayerTypesMenuOpen()) {
      closeLayerTypesMenu();
      return;
    }
    openLayerTypesMenu();
  }

  function isProjectsMenuOpen() {
    if (!$projectsToggle.length || !$projectsMenu.length) {
      return false;
    }
    return $projectsToggle.attr('aria-expanded') === 'true' && !$projectsMenu.is('[hidden]');
  }

  function closeProjectsMenu() {
    if (!$projectsToggle.length || !$projectsMenu.length) {
      return;
    }
    $projectsToggle.attr('aria-expanded', 'false');
    $projectsMenu.attr('hidden', 'hidden');
  }

  function openProjectsMenu() {
    if (!$projectsToggle.length || !$projectsMenu.length) {
      return;
    }
    closeLayerTypesMenu();
    closeSlidesMenu();
    closeQuickTools();
    $projectsToggle.attr('aria-expanded', 'true');
    $projectsMenu.removeAttr('hidden');
  }

  function toggleProjectsMenu() {
    if (isProjectsMenuOpen()) {
      closeProjectsMenu();
      return;
    }
    openProjectsMenu();
  }

  function isSlidesMenuOpen() {
    if (!$slidesToggle.length || !$slidesMenu.length) {
      return false;
    }
    return $slidesToggle.attr('aria-expanded') === 'true' && !$slidesMenu.is('[hidden]');
  }

  function closeSlidesMenu() {
    if (!$slidesToggle.length || !$slidesMenu.length) {
      return;
    }
    if (inlineRenameSlideId) {
      finishInlineSlideRename(true);
    }
    $slidesToggle.attr('aria-expanded', 'false');
    $slidesMenu.attr('hidden', 'hidden');
  }

  function openSlidesMenu() {
    if (!$slidesToggle.length || !$slidesMenu.length) {
      return;
    }
    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();
    renderSlidesMenu();
    closeLayerTypesMenu();
    closeQuickTools();
    closeProjectsMenu();
    $slidesToggle.attr('aria-expanded', 'true');
    $slidesMenu.removeAttr('hidden');
  }

  function toggleSlidesMenu() {
    if (isSlidesMenuOpen()) {
      closeSlidesMenu();
      return;
    }
    openSlidesMenu();
  }

  function setSlideStatus(message, type) {
    if (!$slideStatus.length) {
      return;
    }

    const cleanText = (message || '').toString();
    $slideStatus.removeClass('is-ok is-error');
    if (type === 'ok') {
      $slideStatus.addClass('is-ok');
    } else if (type === 'error') {
      $slideStatus.addClass('is-error');
    }
    $slideStatus.text(cleanText);
  }

  function normalizeProjectName(rawValue) {
    const value = (rawValue || '').toString().trim();
    if (!value) {
      return '';
    }
    return value.replace(/\s+/g, ' ').slice(0, 120);
  }

  function normalizeLayerType(rawValue, fallbackValue) {
    const fallback = (fallbackValue || DEFAULT_LAYER_TYPE).toString().trim().toLowerCase();
    const safeFallback = LAYER_TYPES.indexOf(fallback) !== -1 ? fallback : DEFAULT_LAYER_TYPE;
    const value = (rawValue || '').toString().trim().toLowerCase();
    if (!value) {
      return safeFallback;
    }
    const clean = value.replace(/[^a-z0-9_-]+/g, '-');
    if (LAYER_TYPES.indexOf(clean) !== -1) {
      return clean;
    }
    return safeFallback;
  }

  function setProjectStatus(message, type) {
    if (!$projectStatus.length) {
      return;
    }

    const cleanText = (message || '').toString();
    $projectStatus.removeClass('is-ok is-error');
    if (type === 'ok') {
      $projectStatus.addClass('is-ok');
    } else if (type === 'error') {
      $projectStatus.addClass('is-error');
    }
    $projectStatus.text(cleanText);
  }

  function parseStoredProjects(rawValue) {
    if (!rawValue) {
      return [];
    }
    try {
      const parsed = JSON.parse(rawValue);
      if (Array.isArray(parsed)) {
        return parsed;
      }
    } catch (error) {
      return [];
    }
    return [];
  }

  function sanitizeProjectRecord(rawProject) {
    if (!rawProject || typeof rawProject !== 'object') {
      return null;
    }

    const name = normalizeProjectName(rawProject.name || '');
    if (!name) {
      return null;
    }

    const now = Date.now();
    const createdAtRaw = Number(rawProject.created_at || now);
    const createdAt = Number.isFinite(createdAtRaw) && createdAtRaw > 0 ? createdAtRaw : now;
    const updatedAtRaw = Number(rawProject.updated_at || createdAt);
    const updatedAt = Number.isFinite(updatedAtRaw) && updatedAtRaw > 0 ? updatedAtRaw : createdAt;
    const rawSnapshot = typeof rawProject.snapshot !== 'undefined' && rawProject.snapshot !== null
      ? rawProject.snapshot
      : {
          scene: rawProject.scene || {},
          layers: rawProject.layers || [],
          slides: rawProject.slides || [],
          active_slide_id: rawProject.active_slide_id || '',
        };

    return {
      id: (rawProject.id || '').toString().trim(),
      name: name,
      created_at: createdAt,
      updated_at: updatedAt,
      snapshot: sanitizeSnapshotObject(rawSnapshot),
    };
  }

  function sanitizeProjectCollection(rawItems) {
    if (!Array.isArray(rawItems)) {
      return [];
    }

    const byId = {};
    rawItems.forEach(function (rawProject) {
      const safeProject = sanitizeProjectRecord(rawProject);
      if (!safeProject) {
        return;
      }
      const projectId = safeProject.id || generateProjectId();
      safeProject.id = projectId;
      const existing = byId[projectId];
      if (!existing || Number(safeProject.updated_at || 0) >= Number(existing.updated_at || 0)) {
        byId[projectId] = safeProject;
      }
    });

    return sortProjects(Object.keys(byId).map(function (id) {
      return byId[id];
    })).slice(0, PROJECT_MAX_ITEMS);
  }

  function getStoredProjects() {
    let localProjects = null;
    try {
      const raw = window.localStorage.getItem(PROJECT_STORAGE_KEY);
      if (raw != null) {
        localProjects = parseStoredProjects(raw);
      }
    } catch (error) {
      localProjects = null;
    }

    if (Array.isArray(localProjects)) {
      const safeLocal = sanitizeProjectCollection(localProjects);
      projectMemoryStore = safeLocal.slice(0);
      return safeLocal;
    }

    return sanitizeProjectCollection(projectMemoryStore).slice(0);
  }

  function saveStoredProjects(items) {
    const safeItems = sanitizeProjectCollection(items);
    projectMemoryStore = safeItems.slice(0);
    try {
      window.localStorage.setItem(PROJECT_STORAGE_KEY, JSON.stringify(safeItems));
      return true;
    } catch (error) {
      return false;
    }
  }

  function mergeProjectsByLatest(primaryProjects, secondaryProjects) {
    const mergedById = {};

    function pushMany(items) {
      sanitizeProjectCollection(items).forEach(function (project) {
        const id = (project && project.id ? project.id : '').toString();
        if (!id) {
          return;
        }
        const existing = mergedById[id];
        if (!existing || Number(project.updated_at || 0) >= Number(existing.updated_at || 0)) {
          mergedById[id] = project;
        }
      });
    }

    pushMany(primaryProjects);
    pushMany(secondaryProjects);

    return sortProjects(Object.keys(mergedById).map(function (id) {
      return mergedById[id];
    })).slice(0, PROJECT_MAX_ITEMS);
  }

  function syncProjectsToServer(projects, options) {
    const opts = options || {};
    const safeProjects = sanitizeProjectCollection(projects);

    if (!ajaxUrl || !projectsSyncNonce || !projectsSaveAction) {
      return $.Deferred().resolve({ projects: safeProjects, skipped: true }).promise();
    }

    return $.ajax({
      url: ajaxUrl,
      type: 'POST',
      dataType: 'json',
      data: {
        action: projectsSaveAction,
        nonce: projectsSyncNonce,
        projects: JSON.stringify(safeProjects),
      },
    }).then(function (response) {
      if (!response || response.success !== true || !response.data || !Array.isArray(response.data.projects)) {
        const msg = response && response.data && response.data.message
          ? response.data.message.toString()
          : 'Server save failed.';
        throw new Error(msg);
      }

      const serverProjects = sanitizeProjectCollection(response.data.projects);
      saveStoredProjects(serverProjects);
      if (opts.refreshList) {
        renderProjectList();
      }
      return {
        projects: serverProjects,
        skipped: false,
      };
    });
  }

  function bootstrapProjectsStore() {
    const localProjects = getStoredProjects();
    const merged = mergeProjectsByLatest(localProjects, serverSeedProjects);
    saveStoredProjects(merged);
    return merged;
  }

  function canUseWpMediaLibrary() {
    return !!(window.wp && typeof window.wp.media === 'function');
  }

  function createWpMediaFrame(options) {
    if (!canUseWpMediaLibrary()) {
      setProjectStatus('WordPress Media Library is unavailable. Reload this admin page.', 'error');
      return null;
    }

    return wp.media(options);
  }

  function sortProjects(items) {
    return (items || []).slice().sort(function (a, b) {
      const aStamp = Number(a && a.updated_at ? a.updated_at : 0);
      const bStamp = Number(b && b.updated_at ? b.updated_at : 0);
      return bStamp - aStamp;
    });
  }

  function getProjectOptionLabel(project) {
    const name = normalizeProjectName(project && project.name ? project.name : '') || 'Untitled project';
    const stamp = Number(project && project.updated_at ? project.updated_at : 0);
    if (!Number.isFinite(stamp) || stamp <= 0) {
      return name;
    }
    const date = new Date(stamp);
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    const hh = String(date.getHours()).padStart(2, '0');
    const mm = String(date.getMinutes()).padStart(2, '0');
    return name + ' · ' + y + '-' + m + '-' + d + ' ' + hh + ':' + mm;
  }

  function updateProjectActionState() {
    const hasProject = !!activeProjectId;
    if ($projectLoad.length) {
      $projectLoad.prop('disabled', !hasProject);
    }
    if ($projectDelete.length) {
      $projectDelete.prop('disabled', !hasProject);
    }
    if ($projectExport.length) {
      $projectExport.prop('disabled', !hasProject);
    }
  }

  function renderProjectList(filterQuery) {
    if (!$projectList.length) {
      return;
    }

    const query = (typeof filterQuery === 'string' ? filterQuery : ($projectSearch.val() || '')).toString().trim().toLowerCase();
    const projects = sortProjects(getStoredProjects());
    const filtered = query
      ? projects.filter(function (project) {
          const name = normalizeProjectName(project && project.name ? project.name : '').toLowerCase();
          return name.indexOf(query) !== -1;
        })
      : projects;

    $projectList.empty();
    if (!filtered.length) {
      const $option = $('<option></option>');
      $option.val('');
      $option.text(query ? 'No matching project' : 'No saved project');
      $option.prop('disabled', true);
      $projectList.append($option);
      activeProjectId = '';
      updateProjectActionState();
      return;
    }

    const stillExists = filtered.some(function (project) {
      return (project && project.id ? project.id : '') === activeProjectId;
    });
    if (!stillExists) {
      activeProjectId = (filtered[0] && filtered[0].id ? filtered[0].id : '').toString();
    }

    filtered.forEach(function (project) {
      const id = (project && project.id ? project.id : '').toString();
      if (!id) {
        return;
      }
      const $option = $('<option></option>');
      $option.val(id);
      $option.text(getProjectOptionLabel(project));
      if (id === activeProjectId) {
        $option.prop('selected', true);
      }
      $projectList.append($option);
    });

    if ($projectName.length && activeProjectId) {
      const activeProject = filtered.find(function (project) {
        return (project && project.id ? project.id : '').toString() === activeProjectId;
      });
      if (activeProject) {
        $projectName.val(normalizeProjectName(activeProject.name || ''));
      }
    }

    updateProjectActionState();
  }

  function sanitizeSceneColorMode(rawMode) {
    const mode = (rawMode || '').toString().toLowerCase();
    if (mode === 'rgb' || mode === 'cmyk') {
      return mode;
    }
    return SCENE_DEFAULT_MODE;
  }

  function sanitizeSceneLayoutMode(rawMode) {
    const mode = (rawMode || '').toString().toLowerCase();
    if (mode === 'full_screen') {
      return mode;
    }
    return SCENE_DEFAULT_LAYOUT_MODE;
  }

  function sanitizeSceneLayoutOffset(rawValue) {
    const numeric = Number(rawValue);
    const parsed = Number.isFinite(numeric) ? Math.round(numeric) : SCENE_DEFAULT_LAYOUT_OFFSET;
    return clamp(parsed, -2000, 2000);
  }

  function sanitizeSceneLayoutZIndex(rawValue) {
    const numeric = Number(rawValue);
    const parsed = Number.isFinite(numeric) ? Math.round(numeric) : SCENE_DEFAULT_LAYOUT_Z_INDEX;
    return clamp(parsed, -1000, 1000);
  }

  function parseChannelList(rawValue, count, max, fallback) {
    let values = [];
    if (Array.isArray(rawValue)) {
      values = rawValue.slice(0);
    } else {
      const raw = (rawValue || '').toString().trim();
      values = raw ? raw.split(/[\s,;\/|]+/) : [];
    }

    const safeFallback = Array.isArray(fallback) ? fallback : [];
    const normalized = [];
    for (let i = 0; i < count; i += 1) {
      const candidate = values[i] != null && values[i] !== '' ? values[i] : (safeFallback[i] != null ? safeFallback[i] : 0);
      const numeric = Number(candidate);
      const value = Number.isFinite(numeric) ? Math.round(numeric) : 0;
      normalized.push(clamp(value, 0, max));
    }
    return normalized;
  }

  function formatChannelList(channels) {
    return (Array.isArray(channels) ? channels : []).map(function (value) {
      const numeric = Number(value);
      return String(Number.isFinite(numeric) ? Math.round(numeric) : 0);
    }).join(',');
  }

  function hexToRgbWithFallback(hexColor, fallbackHex) {
    const hex = normalizeHexColor(hexColor, fallbackHex || SCENE_DEFAULT_COLOR).slice(1);
    return [
      parseInt(hex.slice(0, 2), 16),
      parseInt(hex.slice(2, 4), 16),
      parseInt(hex.slice(4, 6), 16),
    ];
  }

  function rgbToHexFromChannels(rgbChannels) {
    const rgb = parseChannelList(rgbChannels, 3, 255, [11, 16, 34]);
    const toHex = function (value) {
      const h = clamp(Math.round(Number(value) || 0), 0, 255).toString(16);
      return h.length === 1 ? '0' + h : h;
    };
    return '#' + toHex(rgb[0]) + toHex(rgb[1]) + toHex(rgb[2]);
  }

  function rgbToCmykChannels(rgbChannels) {
    const rgb = parseChannelList(rgbChannels, 3, 255, [11, 16, 34]);
    const r = rgb[0] / 255;
    const g = rgb[1] / 255;
    const b = rgb[2] / 255;
    const k = 1 - Math.max(r, g, b);
    if (k >= 0.999999) {
      return [0, 0, 0, 100];
    }
    const d = 1 - k;
    const c = ((1 - r - k) / d) * 100;
    const m = ((1 - g - k) / d) * 100;
    const y = ((1 - b - k) / d) * 100;
    return [
      clamp(Math.round(c), 0, 100),
      clamp(Math.round(m), 0, 100),
      clamp(Math.round(y), 0, 100),
      clamp(Math.round(k * 100), 0, 100),
    ];
  }

  function cmykToRgbChannels(cmykChannels) {
    const cmyk = parseChannelList(cmykChannels, 4, 100, [68, 53, 0, 87]);
    const c = cmyk[0] / 100;
    const m = cmyk[1] / 100;
    const y = cmyk[2] / 100;
    const k = cmyk[3] / 100;
    return [
      clamp(Math.round(255 * (1 - c) * (1 - k)), 0, 255),
      clamp(Math.round(255 * (1 - m) * (1 - k)), 0, 255),
      clamp(Math.round(255 * (1 - y) * (1 - k)), 0, 255),
    ];
  }

  function sanitizeSnapshotScene(scene) {
    const safeScene = scene && typeof scene === 'object' ? scene : {};
    const mode = sanitizeSceneColorMode(safeScene.bg_color_mode);
    const hexInput = normalizeHexColor((safeScene.bg_color || '').toString(), SCENE_DEFAULT_COLOR);
    const rgbInput = parseChannelList(safeScene.bg_color_rgb || '', 3, 255, hexToRgbWithFallback(hexInput, SCENE_DEFAULT_COLOR));
    const cmykInput = parseChannelList(safeScene.bg_color_cmyk || '', 4, 100, rgbToCmykChannels(rgbInput));

    let resolvedHex = hexInput;
    if (mode === 'rgb') {
      resolvedHex = rgbToHexFromChannels(rgbInput);
    } else if (mode === 'cmyk') {
      resolvedHex = rgbToHexFromChannels(cmykToRgbChannels(cmykInput));
    }

    const resolvedRgb = hexToRgbWithFallback(resolvedHex, SCENE_DEFAULT_COLOR);
    const resolvedCmyk = rgbToCmykChannels(resolvedRgb);

    return {
      bg_image: (safeScene.bg_image || '').toString(),
      bg_color: resolvedHex,
      bg_color_mode: mode,
      bg_color_rgb: formatChannelList(resolvedRgb),
      bg_color_cmyk: formatChannelList(resolvedCmyk),
      layout_mode: sanitizeSceneLayoutMode(safeScene.layout_mode),
      layout_offset_top: sanitizeSceneLayoutOffset(safeScene.layout_offset_top),
      layout_offset_right: sanitizeSceneLayoutOffset(safeScene.layout_offset_right),
      layout_offset_bottom: sanitizeSceneLayoutOffset(safeScene.layout_offset_bottom),
      layout_offset_left: sanitizeSceneLayoutOffset(safeScene.layout_offset_left),
      layout_z_index: sanitizeSceneLayoutZIndex(safeScene.layout_z_index),
      card_align: (safeScene.card_align || 'center').toString(),
      title: (safeScene.title || '').toString(),
      subtitle: (safeScene.subtitle || '').toString(),
      footer_text: (safeScene.footer_text || '').toString(),
      show_layers: safeScene.show_layers ? 1 : 0,
      stage_w: String(safeScene.stage_w || $stageWidth.val() || '1240'),
      stage_h: String(safeScene.stage_h || $stageHeight.val() || '768'),
    };
  }

  function sanitizeSnapshotLayers(layers) {
    const safeLayers = Array.isArray(layers) ? layers : [];
    return safeLayers.map(function (layer) {
      const safeLayer = layer && typeof layer === 'object' ? layer : {};
      return {
        id: (safeLayer.id || '').toString(),
        name: (safeLayer.name || 'Layer').toString(),
        type: normalizeLayerType(safeLayer.type || DEFAULT_LAYER_TYPE, DEFAULT_LAYER_TYPE),
        image: (safeLayer.image || '').toString(),
        x: (safeLayer.x || '50%').toString(),
        y: (safeLayer.y || '50%').toString(),
        w: (safeLayer.w || '36%').toString(),
        z: String(safeLayer.z != null ? safeLayer.z : '2'),
        opacity: (safeLayer.opacity || '1').toString(),
        range: (safeLayer.range || '24px').toString(),
        start: (safeLayer.start || '0s').toString(),
        duration: (safeLayer.duration || '16s').toString(),
        float: safeLayer.float ? 1 : 0,
        hidden: safeLayer.hidden ? 1 : 0,
        locked: safeLayer.locked ? 1 : 0,
        accent: normalizeHexColor(safeLayer.accent, TIMELINE_DEFAULT_ACCENT),
        accent_enabled: safeLayer.accent_enabled ? 1 : 0,
        anim_effect: normalizeAnimationChoice('effect', safeLayer.anim_effect || ANIMATION_DEFAULTS.effect),
        anim_direction: normalizeAnimationChoice('direction', safeLayer.anim_direction || ANIMATION_DEFAULTS.direction),
        anim_speed: normalizeAnimationChoice('speed', safeLayer.anim_speed || ANIMATION_DEFAULTS.speed),
        anim_easing: normalizeAnimationChoice('easing', safeLayer.anim_easing || ANIMATION_DEFAULTS.easing),
        anim_delay: normalizeAnimationTime(safeLayer.anim_delay || ANIMATION_DEFAULTS.delay, ANIMATION_DEFAULTS.delay),
        anim_duration: normalizeAnimationTime(safeLayer.anim_duration || ANIMATION_DEFAULTS.duration, ANIMATION_DEFAULTS.duration),
      };
    });
  }

  function normalizeSlideName(rawValue, index) {
    const raw = (rawValue || '').toString().trim();
    if (!raw) {
      const safeIndex = Number.isFinite(index) ? index + 1 : 1;
      return 'Slide ' + String(Math.max(1, safeIndex));
    }
    return raw.replace(/\s+/g, ' ').slice(0, 120);
  }

  function generateSlideId() {
    return 'slide_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 8);
  }

  function cloneSnapshotPayload(payload) {
    try {
      return JSON.parse(JSON.stringify(payload || {}));
    } catch (error) {
      return payload || {};
    }
  }

  function buildFallbackSlideSnapshot(sourceSnapshot) {
    const safeSnapshot = sourceSnapshot && typeof sourceSnapshot === 'object' ? sourceSnapshot : {};
    return {
      scene: sanitizeSnapshotScene(safeSnapshot.scene || {}),
      layers: sanitizeSnapshotLayers(safeSnapshot.layers || []),
    };
  }

  function sanitizeSnapshotSlides(rawSlides, fallbackSnapshot) {
    const fallback = buildFallbackSlideSnapshot(fallbackSnapshot || {});
    const sourceSlides = Array.isArray(rawSlides) ? rawSlides : [];
    const slides = [];
    const usedIds = {};

    sourceSlides.forEach(function (slideLike, index) {
      if (!slideLike || typeof slideLike !== 'object') {
        return;
      }

      const sourceSnapshot = slideLike.snapshot && typeof slideLike.snapshot === 'object'
        ? slideLike.snapshot
        : slideLike;
      const scene = sanitizeSnapshotScene(sourceSnapshot.scene || fallback.scene);
      let layers = sanitizeSnapshotLayers(sourceSnapshot.layers || fallback.layers);
      if (!layers.length) {
        layers = sanitizeSnapshotLayers(fallback.layers);
      }

      let slideId = (slideLike.id || generateSlideId()).toString().trim();
      if (!slideId || usedIds[slideId]) {
        slideId = generateSlideId();
      }
      usedIds[slideId] = true;

      slides.push({
        id: slideId,
        name: normalizeSlideName(slideLike.name, index),
        visible: slideLike && slideLike.visible === 0 ? 0 : 1,
        snapshot: {
          scene: scene,
          layers: layers,
        },
      });
    });

    if (!slides.length) {
      const firstSlideId = generateSlideId();
      slides.push({
        id: firstSlideId,
        name: normalizeSlideName('Slide 1', 0),
        visible: 1,
        snapshot: fallback,
      });
      usedIds[firstSlideId] = true;
    }

    return slides;
  }

  function resolveActiveSlideId(slides, requestedId) {
    const safeSlides = Array.isArray(slides) ? slides : [];
    if (!safeSlides.length) {
      return '';
    }

    const desiredId = (requestedId || '').toString();
    if (desiredId && safeSlides.some(function (slide) { return slide && slide.id === desiredId; })) {
      return desiredId;
    }

    return (safeSlides[0] && safeSlides[0].id ? safeSlides[0].id : '').toString();
  }

  function sanitizeSnapshotObject(snapshotLike) {
    const safeSnapshot = snapshotLike && typeof snapshotLike === 'object' ? snapshotLike : {};
    const fallback = buildFallbackSlideSnapshot({
      scene: safeSnapshot.scene || {},
      layers: safeSnapshot.layers || [],
    });
    const slides = sanitizeSnapshotSlides(safeSnapshot.slides || [], fallback);
    const activeId = resolveActiveSlideId(slides, safeSnapshot.active_slide_id);
    const activeSlide = slides.find(function (slide) {
      return slide && slide.id === activeId;
    }) || slides[0];
    const activeSnapshot = activeSlide && activeSlide.snapshot ? activeSlide.snapshot : fallback;

    return {
      scene: sanitizeSnapshotScene(activeSnapshot.scene || fallback.scene),
      layers: sanitizeSnapshotLayers(activeSnapshot.layers || fallback.layers),
      slides: slides,
      active_slide_id: activeId,
    };
  }

  function getCurrentSceneSnapshot() {
    return sanitizeSnapshotScene({
      bg_image: $('#cavinx-auth-scene-bg').val(),
      bg_color: $sceneColorHex.val(),
      bg_color_mode: $sceneColorMode.val(),
      bg_color_rgb: $sceneColorRgbHidden.val(),
      bg_color_cmyk: $sceneColorCmykHidden.val(),
      layout_mode: $sceneLayoutMode.val(),
      layout_offset_top: $sceneLayoutOffsetTop.val(),
      layout_offset_right: $sceneLayoutOffsetRight.val(),
      layout_offset_bottom: $sceneLayoutOffsetBottom.val(),
      layout_offset_left: $sceneLayoutOffsetLeft.val(),
      layout_z_index: $sceneLayoutZIndex.val(),
      card_align: $('#cavinx-auth-card-align').val(),
      title: $('#cavinx-auth-card-title').val(),
      subtitle: $('#cavinx-auth-card-subtitle').val(),
      footer_text: $('#cavinx-auth-card-footer').val(),
      show_layers: $('#cavinx-auth-show-layers').is(':checked') ? 1 : 0,
      stage_w: $stageWidth.val(),
      stage_h: $stageHeight.val(),
    });
  }

  function getCurrentLayersSnapshot() {
    return sanitizeSnapshotLayers(
      getRows().map(function () {
        const $row = $(this);
        return {
          id: getField($row, 'id').val(),
          name: getField($row, 'name').val(),
          type: getField($row, 'type').val(),
          image: getField($row, 'image').val(),
          x: getField($row, 'x').val(),
          y: getField($row, 'y').val(),
          w: getField($row, 'w').val(),
          z: getField($row, 'z').val(),
          opacity: getField($row, 'opacity').val(),
          range: getField($row, 'range').val(),
          start: getField($row, 'start').val(),
          duration: getField($row, 'duration').val(),
          float: getField($row, 'float').is(':checked') ? 1 : 0,
          hidden: getField($row, 'hidden').is(':checked') ? 1 : 0,
          locked: getField($row, 'locked').is(':checked') ? 1 : 0,
          accent: getField($row, 'accent').val(),
          accent_enabled: getField($row, 'accent_enabled').is(':checked') ? 1 : 0,
          anim_effect: getField($row, 'anim_effect').val(),
          anim_direction: getField($row, 'anim_direction').val(),
          anim_speed: getField($row, 'anim_speed').val(),
          anim_easing: getField($row, 'anim_easing').val(),
          anim_delay: getField($row, 'anim_delay').val(),
          anim_duration: getField($row, 'anim_duration').val(),
        };
      }).get()
    );
  }

  function buildLiveSlideSnapshot() {
    return {
      scene: getCurrentSceneSnapshot(),
      layers: getCurrentLayersSnapshot(),
    };
  }

  function findSlideIndexById(slideId) {
    const safeId = (slideId || '').toString();
    if (!safeId || !slidesState.length) {
      return -1;
    }
    return slidesState.findIndex(function (slide) {
      return slide && (slide.id || '').toString() === safeId;
    });
  }

  function getActiveSlide() {
    const index = findSlideIndexById(activeSlideId);
    if (index >= 0) {
      return slidesState[index];
    }
    return slidesState.length ? slidesState[0] : null;
  }

  function ensureSlidesStateInitialized() {
    if (Array.isArray(slidesState) && slidesState.length) {
      activeSlideId = resolveActiveSlideId(slidesState, activeSlideId);
      return;
    }
    const fallback = buildLiveSlideSnapshot();
    slidesState = sanitizeSnapshotSlides([], fallback);
    activeSlideId = resolveActiveSlideId(slidesState, '');
  }

  function syncActiveSlideSnapshot() {
    ensureSlidesStateInitialized();
    const index = findSlideIndexById(activeSlideId);
    if (index < 0 || !slidesState[index]) {
      return;
    }

    const active = slidesState[index];
    active.snapshot = buildLiveSlideSnapshot();
    active.name = normalizeSlideName(active.name, index);
    slidesState[index] = active;
  }

  function updateSlideActionState() {
    const hasSlides = Array.isArray(slidesState) && slidesState.length > 0;

    if ($slideAdd.length) {
      $slideAdd.prop('disabled', false);
    }
    if ($slideImport.length) {
      $slideImport.prop('disabled', false);
    }
    if ($slideExport.length) {
      $slideExport.prop('disabled', !hasSlides);
    }
  }

  function renderSlidesMenu() {
    if (!$slideGrid.length) {
      return;
    }

    ensureSlidesStateInitialized();
    $slideGrid.empty();
    slidesState.forEach(function (slide, index) {
      if (!slide || !slide.id) {
        return;
      }
      const isActive = slide.id === activeSlideId;
      const isVisible = slide.visible === 0 ? false : true;
      const slideLabel = normalizeSlideName(slide.name, index).toUpperCase();
      const canDelete = slidesState.length > 1;
      const canMoveUp = index > 0;
      const canMoveDown = index < slidesState.length - 1;

      const $row = $('<div class="cavinx-auth-slide-row" role="listitem"></div>');
      $row.attr('data-slide-id', slide.id);
      if (isActive) {
        $row.addClass('is-active');
      }
      if (!isVisible) {
        $row.addClass('is-hidden');
      }

      const $nameButton = $('<button type="button" class="cavinx-auth-slide-row__name"></button>');
      $nameButton.attr('data-slide-action', 'open');
      $nameButton.attr('data-slide-id', slide.id);
      $nameButton.attr('title', slideLabel);
      $nameButton.text(slideLabel);
      $row.append($nameButton);

      const actions = [
        {
          key: 'duplicate',
          icon: 'dashicons-admin-page',
          title: 'Duplicate slide',
          disabled: false,
        },
        {
          key: 'visibility',
          icon: isVisible ? 'dashicons-visibility' : 'dashicons-hidden',
          title: isVisible ? 'Hide slide from composition' : 'Show slide in composition',
          disabled: false,
          active: isVisible,
        },
        {
          key: 'delete',
          icon: 'dashicons-trash',
          title: 'Delete slide',
          disabled: !canDelete,
        },
        {
          key: 'up',
          icon: 'dashicons-arrow-up-alt2',
          title: 'Move slide up',
          disabled: !canMoveUp,
        },
        {
          key: 'down',
          icon: 'dashicons-arrow-down-alt2',
          title: 'Move slide down',
          disabled: !canMoveDown,
        },
      ];

      actions.forEach(function (action) {
        const $actionButton = $('<button type="button" class="cavinx-auth-slide-row__action"></button>');
        $actionButton.attr('data-slide-action', action.key);
        $actionButton.attr('data-slide-id', slide.id);
        $actionButton.attr('aria-label', action.title);
        $actionButton.attr('title', action.title);
        if (action.disabled) {
          $actionButton.prop('disabled', true);
        }
        if (action.active) {
          $actionButton.addClass('is-active');
        }
        $actionButton.append('<span class="dashicons ' + action.icon + '" aria-hidden="true"></span>');
        $row.append($actionButton);
      });

      $slideGrid.append($row);
    });

    if (!slidesState.length) {
      $slideGrid.append('<div class="cavinx-auth-slide-row cavinx-auth-slide-row--empty">No slides yet.</div>');
    }

    updateSlideActionState();
  }

  function setSceneColorModeUi(mode) {
    const safeMode = sanitizeSceneColorMode(mode || $sceneColorMode.val());
    if ($sceneColorMode.length) {
      $sceneColorMode.val(safeMode);
    }
    if ($sceneColorGroups.length) {
      $sceneColorGroups.removeClass('is-active');
      $sceneColorGroups.filter('[data-mode="' + safeMode + '"]').addClass('is-active');
    }
    return safeMode;
  }

  function readSceneRgbInputs() {
    return parseChannelList(
      [$sceneColorR.val(), $sceneColorG.val(), $sceneColorB.val()],
      3,
      255,
      hexToRgbWithFallback(SCENE_DEFAULT_COLOR, SCENE_DEFAULT_COLOR)
    );
  }

  function readSceneCmykInputs() {
    return parseChannelList(
      [$sceneColorC.val(), $sceneColorM.val(), $sceneColorY.val(), $sceneColorK.val()],
      4,
      100,
      [68, 53, 0, 87]
    );
  }

  function writeSceneColorInputsFromHex(hexValue) {
    const safeHex = normalizeHexColor(hexValue, SCENE_DEFAULT_COLOR);
    const rgb = hexToRgbWithFallback(safeHex, SCENE_DEFAULT_COLOR);
    const cmyk = rgbToCmykChannels(rgb);

    if ($sceneColorHex.length) {
      $sceneColorHex.val(safeHex);
    }
    if ($sceneColorPicker.length) {
      $sceneColorPicker.val(safeHex);
    }

    $sceneColorR.val(String(rgb[0]));
    $sceneColorG.val(String(rgb[1]));
    $sceneColorB.val(String(rgb[2]));
    $sceneColorC.val(String(cmyk[0]));
    $sceneColorM.val(String(cmyk[1]));
    $sceneColorY.val(String(cmyk[2]));
    $sceneColorK.val(String(cmyk[3]));

    if ($sceneColorRgbHidden.length) {
      $sceneColorRgbHidden.val(formatChannelList(rgb));
    }
    if ($sceneColorCmykHidden.length) {
      $sceneColorCmykHidden.val(formatChannelList(cmyk));
    }

    return safeHex;
  }

  function normalizeSceneColorControls(mode, source) {
    const safeMode = setSceneColorModeUi(mode);
    let nextHex = SCENE_DEFAULT_COLOR;

    if (safeMode === 'rgb') {
      const rgb = source && source.rgb ? parseChannelList(source.rgb, 3, 255, readSceneRgbInputs()) : readSceneRgbInputs();
      nextHex = rgbToHexFromChannels(rgb);
    } else if (safeMode === 'cmyk') {
      const cmyk = source && source.cmyk ? parseChannelList(source.cmyk, 4, 100, readSceneCmykInputs()) : readSceneCmykInputs();
      nextHex = rgbToHexFromChannels(cmykToRgbChannels(cmyk));
    } else {
      const fromSource = source && source.hex ? source.hex : ($sceneColorHex.val() || '');
      nextHex = normalizeHexColor(fromSource, SCENE_DEFAULT_COLOR);
    }

    return writeSceneColorInputsFromHex(nextHex);
  }

  function applySceneLayersToEditor(sceneInput, layersInput) {
    const scene = sanitizeSnapshotScene(sceneInput || {});
    const layers = sanitizeSnapshotLayers(layersInput || []);

    $('#cavinx-auth-scene-bg').val(scene.bg_image);
    setSceneColorModeUi(scene.bg_color_mode);
    writeSceneColorInputsFromHex(scene.bg_color);
    if ($sceneLayoutMode.length) {
      $sceneLayoutMode.val(scene.layout_mode);
    }
    if ($sceneLayoutOffsetTop.length) {
      $sceneLayoutOffsetTop.val(String(scene.layout_offset_top));
    }
    if ($sceneLayoutOffsetRight.length) {
      $sceneLayoutOffsetRight.val(String(scene.layout_offset_right));
    }
    if ($sceneLayoutOffsetBottom.length) {
      $sceneLayoutOffsetBottom.val(String(scene.layout_offset_bottom));
    }
    if ($sceneLayoutOffsetLeft.length) {
      $sceneLayoutOffsetLeft.val(String(scene.layout_offset_left));
    }
    if ($sceneLayoutZIndex.length) {
      $sceneLayoutZIndex.val(String(scene.layout_z_index));
    }
    $('#cavinx-auth-card-align').val(scene.card_align);
    $('#cavinx-auth-card-title').val(scene.title);
    $('#cavinx-auth-card-subtitle').val(scene.subtitle);
    $('#cavinx-auth-card-footer').val(scene.footer_text);
    $('#cavinx-auth-show-layers').prop('checked', !!scene.show_layers);
    $stageWidth.val(scene.stage_w);
    $stageHeight.val(scene.stage_h);

    $tbody.empty();
    if (!layers.length) {
      $tbody.append(createLayerRowFromData({}, 0));
    } else {
      layers.forEach(function (layer, index) {
        $tbody.append(createLayerRowFromData(layer, index));
      });
    }

    getRows().each(function () {
      updateRowState($(this));
      getLayerId($(this));
    });

    renumberRows();
    selectedLayerId = '';
    inlineRenameLayerId = '';
    openTimelineAccentLayerId = '';
    syncDesktopPresetFromInputs();
    updateDeviceControls();
    renderPreview();
    setRowSelected(getRows().first());
  }

  function openSlideById(slideId, options) {
    const opts = options || {};
    const targetId = (slideId || '').toString();
    if (!targetId) {
      setSlideStatus('Select a slide first.', 'error');
      return false;
    }

    ensureSlidesStateInitialized();
    if (opts.persistCurrent !== false) {
      syncActiveSlideSnapshot();
    }

    const index = findSlideIndexById(targetId);
    if (index < 0) {
      setSlideStatus('Slide not found.', 'error');
      renderSlidesMenu();
      return false;
    }

    activeSlideId = slidesState[index].id;
    applySceneLayersToEditor(slidesState[index].snapshot.scene, slidesState[index].snapshot.layers);
    renderSlidesMenu();
    setSlideStatus('Slide opened.', 'ok');
    return true;
  }

  function addSlideFromUi() {
    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();

    const requestedName = normalizeSlideName('Slide ' + String(slidesState.length + 1), slidesState.length);
    const baseSnapshot = buildLiveSlideSnapshot();
    const newSlide = {
      id: generateSlideId(),
      name: requestedName,
      visible: 1,
      snapshot: cloneSnapshotPayload(baseSnapshot),
    };

    slidesState.push(newSlide);
    activeSlideId = newSlide.id;
    renderSlidesMenu();
    applySceneLayersToEditor(newSlide.snapshot.scene, newSlide.snapshot.layers);
    setSlideStatus('Slide added.', 'ok');
    return true;
  }

  function duplicateSlideById(slideId) {
    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();

    const targetId = (slideId || activeSlideId || '').toString();
    const index = findSlideIndexById(targetId);
    if (index < 0) {
      setSlideStatus('Select a slide first.', 'error');
      return false;
    }

    const source = slidesState[index];
    const duplicated = {
      id: generateSlideId(),
      name: normalizeSlideName(normalizeSlideName(source.name, index) + ' Copy', index + 1),
      visible: source && source.visible === 0 ? 0 : 1,
      snapshot: cloneSnapshotPayload(source && source.snapshot ? source.snapshot : buildLiveSlideSnapshot()),
    };

    slidesState.splice(index + 1, 0, duplicated);
    activeSlideId = duplicated.id;
    applySceneLayersToEditor(duplicated.snapshot.scene, duplicated.snapshot.layers);
    renderSlidesMenu();
    setSlideStatus('Slide duplicated.', 'ok');
    return true;
  }

  function renameSlideById(slideId) {
    return startInlineSlideRename(slideId);
  }

  function moveSlideById(slideId, direction) {
    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();

    const targetId = (slideId || activeSlideId || '').toString();
    const index = findSlideIndexById(targetId);
    if (index < 0) {
      setSlideStatus('Select a slide first.', 'error');
      return false;
    }

    const offset = direction === 'down' ? 1 : -1;
    const nextIndex = index + offset;
    if (nextIndex < 0 || nextIndex >= slidesState.length) {
      return false;
    }

    const currentActiveId = activeSlideId;
    const moving = slidesState.splice(index, 1)[0];
    slidesState.splice(nextIndex, 0, moving);
    activeSlideId = resolveActiveSlideId(slidesState, currentActiveId || moving.id);
    renderSlidesMenu();
    setSlideStatus(direction === 'down' ? 'Slide moved down.' : 'Slide moved up.', 'ok');
    return true;
  }

  function deleteSlideById(slideId) {
    ensureSlidesStateInitialized();
    const targetId = (slideId || activeSlideId || '').toString();
    const index = findSlideIndexById(targetId);
    if (index < 0) {
      setSlideStatus('Select a slide first.', 'error');
      return false;
    }

    if (slidesState.length <= 1) {
      setSlideStatus('At least one slide is required.', 'error');
      return false;
    }

    const slide = slidesState[index];
    const slideName = normalizeSlideName(slide && slide.name ? slide.name : '', index);
    if (!window.confirm('Delete slide "' + slideName + '"?')) {
      return false;
    }

    syncActiveSlideSnapshot();
    const wasActive = slide.id === activeSlideId;
    slidesState.splice(index, 1);

    if (wasActive) {
      const nextIndex = Math.min(index, slidesState.length - 1);
      const nextSlide = slidesState[nextIndex] || slidesState[0];
      activeSlideId = nextSlide && nextSlide.id ? nextSlide.id : '';
      if (nextSlide && nextSlide.snapshot) {
        applySceneLayersToEditor(nextSlide.snapshot.scene, nextSlide.snapshot.layers);
      }
    } else {
      activeSlideId = resolveActiveSlideId(slidesState, activeSlideId);
      const activeSlide = getActiveSlide();
      if (activeSlide && activeSlide.snapshot) {
        applySceneLayersToEditor(activeSlide.snapshot.scene, activeSlide.snapshot.layers);
      }
    }

    renderSlidesMenu();
    setSlideStatus('Slide deleted.', 'ok');
    return true;
  }

  function toggleSlideVisibilityById(slideId) {
    ensureSlidesStateInitialized();
    const targetId = (slideId || activeSlideId || '').toString();
    const index = findSlideIndexById(targetId);
    if (index < 0) {
      setSlideStatus('Select a slide first.', 'error');
      return false;
    }

    slidesState[index].visible = slidesState[index].visible === 0 ? 1 : 0;
    renderSlidesMenu();
    setSlideStatus(slidesState[index].visible === 0 ? 'Slide hidden from composition.' : 'Slide visible in composition.', 'ok');
    return true;
  }

  function runSlideRowAction(action, slideId) {
    const safeAction = (action || '').toString();
    const safeId = (slideId || '').toString();
    if (!safeAction || !safeId) {
      return false;
    }

    if (safeAction === 'open') {
      return openSlideById(safeId);
    }
    if (safeAction === 'duplicate') {
      return duplicateSlideById(safeId);
    }
    if (safeAction === 'visibility') {
      return toggleSlideVisibilityById(safeId);
    }
    if (safeAction === 'delete') {
      return deleteSlideById(safeId);
    }
    if (safeAction === 'up') {
      return moveSlideById(safeId, 'up');
    }
    if (safeAction === 'down') {
      return moveSlideById(safeId, 'down');
    }
    if (safeAction === 'rename') {
      return renameSlideById(safeId);
    }

    return false;
  }

  function getInlineSlideRenameInput(slideId) {
    const safeSlideId = (slideId || '').toString();
    if (!safeSlideId) {
      return $slideGrid.find('.cavinx-auth-slide-rename-input').first();
    }
    return $slideGrid
      .find('.cavinx-auth-slide-row[data-slide-id="' + safeSlideId + '"] .cavinx-auth-slide-rename-input')
      .first();
  }

  function startInlineSlideRename(slideId) {
    ensureSlidesStateInitialized();
    const safeSlideId = (slideId || activeSlideId || '').toString();
    const index = findSlideIndexById(safeSlideId);
    if (index < 0) {
      setSlideStatus('Select a slide first.', 'error');
      return false;
    }

    if (inlineRenameSlideId === safeSlideId) {
      const $currentInput = getInlineSlideRenameInput(safeSlideId);
      if ($currentInput.length) {
        $currentInput.trigger('focus').trigger('select');
        return true;
      }
    }

    if (inlineRenameSlideId && inlineRenameSlideId !== safeSlideId) {
      finishInlineSlideRename(true);
    }

    const $row = $slideGrid.find('.cavinx-auth-slide-row[data-slide-id="' + safeSlideId + '"]').first();
    const $nameHost = $row.find('.cavinx-auth-slide-row__name').first();
    if (!$row.length || !$nameHost.length) {
      return false;
    }

    const currentName = normalizeSlideName(slidesState[index].name, index);
    const $input = $('<input type="text" class="cavinx-auth-slide-rename-input" maxlength="120" autocomplete="off">');
    $input.val(currentName);

    inlineRenameSlideId = safeSlideId;
    $row.addClass('is-renaming');
    $nameHost.empty().append($input).attr('title', currentName);

    window.setTimeout(function () {
      $input.trigger('focus').trigger('select');
    }, 10);

    return true;
  }

  function finishInlineSlideRename(commit) {
    const slideId = (inlineRenameSlideId || '').toString();
    if (!slideId) {
      return;
    }

    const index = findSlideIndexById(slideId);
    const $input = getInlineSlideRenameInput(slideId);
    inlineRenameSlideId = '';

    if (!$input.length || index < 0) {
      renderSlidesMenu();
      return;
    }

    if (!commit) {
      renderSlidesMenu();
      return;
    }

    const rawValue = ($input.val() || '').toString();
    const nextName = normalizeSlideName(rawValue, index);
    const prevName = normalizeSlideName(slidesState[index].name, index);

    if (prevName !== nextName) {
      slidesState[index].name = nextName;
      setSlideStatus('Slide renamed.', 'ok');
    }
    renderSlidesMenu();
  }

  function exportSlideById(slideId) {
    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();

    const targetId = (slideId || activeSlideId || '').toString();
    const index = findSlideIndexById(targetId);
    if (index < 0 || !slidesState[index]) {
      setSlideStatus('Select a slide first.', 'error');
      return false;
    }

    const slide = slidesState[index];
    const safeName = normalizeSlideName(slide.name, index)
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '') || 'slide';
    const stamp = new Date().toISOString().slice(0, 19).replace(/[-:T]/g, '');
    const payload = {
      type: 'cavinx_auth_visualizer_slide',
      exported_at: new Date().toISOString(),
      plugin_version: pluginVersion,
      slide: cloneSnapshotPayload(slide),
    };

    downloadJsonFile(JSON.stringify(payload, null, 2), safeName + '-' + stamp + '.json');
    setSlideStatus('Slide exported.', 'ok');
    return true;
  }

  function importSlideFromPayload(payload) {
    if (!payload || typeof payload !== 'object') {
      setSlideStatus('Invalid slide file.', 'error');
      return false;
    }

    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();

    let sourceSlide = null;
    if (payload.slide && typeof payload.slide === 'object') {
      sourceSlide = payload.slide;
    } else if (payload.snapshot && typeof payload.snapshot === 'object') {
      sourceSlide = payload;
    } else if (payload.scene || payload.layers) {
      sourceSlide = payload;
    } else if (Array.isArray(payload.slides) && payload.slides.length) {
      sourceSlide = payload.slides[0];
    }

    if (!sourceSlide || typeof sourceSlide !== 'object') {
      setSlideStatus('Invalid slide format.', 'error');
      return false;
    }

    const normalized = sanitizeSnapshotSlides([sourceSlide], buildLiveSlideSnapshot());
    if (!normalized.length) {
      setSlideStatus('Import failed: slide data is empty.', 'error');
      return false;
    }

    const imported = normalized[0];
    imported.id = generateSlideId();
    imported.name = normalizeSlideName(imported.name, slidesState.length);

    const activeIndex = findSlideIndexById(activeSlideId);
    const insertAt = activeIndex >= 0 ? activeIndex + 1 : slidesState.length;
    slidesState.splice(insertAt, 0, imported);
    activeSlideId = imported.id;

    applySceneLayersToEditor(imported.snapshot.scene, imported.snapshot.layers);
    renderSlidesMenu();
    setSlideStatus('Slide imported.', 'ok');
    return true;
  }

  function importSlideFromFile(file, fileInput) {
    const reader = new FileReader();
    reader.onload = function (loadEvent) {
      try {
        const text = ((loadEvent && loadEvent.target && loadEvent.target.result) || '').toString();
        const payload = JSON.parse(text);
        importSlideFromPayload(payload);
      } catch (error) {
        setSlideStatus('Import failed: invalid JSON.', 'error');
      }
      if (fileInput) {
        fileInput.value = '';
      }
    };
    reader.onerror = function () {
      setSlideStatus('Import failed: unable to read file.', 'error');
      if (fileInput) {
        fileInput.value = '';
      }
    };
    reader.readAsText(file);
  }

  function buildCurrentSnapshot() {
    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();

    const normalizedSlides = sanitizeSnapshotSlides(slidesState, buildLiveSlideSnapshot());
    const resolvedActiveId = resolveActiveSlideId(normalizedSlides, activeSlideId);
    const activeSlide = normalizedSlides.find(function (slide) {
      return slide && slide.id === resolvedActiveId;
    }) || normalizedSlides[0];

    slidesState = normalizedSlides;
    activeSlideId = resolvedActiveId;

    return {
      scene: sanitizeSnapshotScene(activeSlide && activeSlide.snapshot ? activeSlide.snapshot.scene : {}),
      layers: sanitizeSnapshotLayers(activeSlide && activeSlide.snapshot ? activeSlide.snapshot.layers : []),
      slides: normalizedSlides,
      active_slide_id: resolvedActiveId,
    };
  }

  function createLayerRowFromData(layerData, index) {
    const html = rowTemplate.replace(/__index__/g, String(index));
    const $row = $(html);
    const safeLayer = layerData && typeof layerData === 'object' ? layerData : {};
    const textKeys = [
      'id',
      'name',
      'type',
      'image',
      'x',
      'y',
      'w',
      'z',
      'opacity',
      'range',
      'start',
      'duration',
      'accent',
      'anim_effect',
      'anim_direction',
      'anim_speed',
      'anim_easing',
      'anim_delay',
      'anim_duration',
    ];

    textKeys.forEach(function (key) {
      const $field = getField($row, key);
      if (!$field.length || safeLayer[key] === undefined || safeLayer[key] === null) {
        return;
      }
      $field.val(String(safeLayer[key]));
    });

    const boolKeys = ['float', 'hidden', 'locked', 'accent_enabled'];
    boolKeys.forEach(function (key) {
      const $field = getField($row, key);
      if (!$field.length) {
        return;
      }
      $field.prop('checked', !!safeLayer[key]);
    });

    if (!getField($row, 'id').val()) {
      getField($row, 'id').val(makeLayerId());
    }

    return $row;
  }

  function applySnapshot(snapshot, options) {
    const opts = options || {};
    if (!snapshot || typeof snapshot !== 'object') {
      if (!opts.silentProjectStatus) {
        setProjectStatus('Invalid project data.', 'error');
      }
      return false;
    }

    const normalizedSnapshot = sanitizeSnapshotObject(snapshot);
    slidesState = sanitizeSnapshotSlides(normalizedSnapshot.slides, {
      scene: normalizedSnapshot.scene,
      layers: normalizedSnapshot.layers,
    });
    activeSlideId = resolveActiveSlideId(slidesState, normalizedSnapshot.active_slide_id);

    const activeSlide = getActiveSlide();
    if (activeSlide && activeSlide.snapshot) {
      applySceneLayersToEditor(activeSlide.snapshot.scene, activeSlide.snapshot.layers);
    } else {
      applySceneLayersToEditor(normalizedSnapshot.scene, normalizedSnapshot.layers);
    }
    renderSlidesMenu();
    setSlideStatus('Slide ready.', 'ok');
    if (!opts.silentProjectStatus) {
      setProjectStatus('Project loaded.', 'ok');
    }
    return true;
  }

  function generateProjectId() {
    return 'proj_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 8);
  }

  function getProjectById(projectId) {
    const id = (projectId || '').toString();
    if (!id) {
      return null;
    }
    const projects = getStoredProjects();
    return projects.find(function (project) {
      return (project && project.id ? project.id : '').toString() === id;
    }) || null;
  }

  function saveProjectToStorage(projectName) {
    const name = normalizeProjectName(projectName || $projectName.val());
    if (!name) {
      setProjectStatus('Project name is required.', 'error');
      return false;
    }

    const snapshot = buildCurrentSnapshot();
    const projects = getStoredProjects();
    const now = Date.now();
    let existing = null;

    if (activeProjectId) {
      existing = projects.find(function (project) {
        return (project && project.id ? project.id : '').toString() === activeProjectId;
      }) || null;
    }

    if (existing) {
      existing.name = name;
      existing.snapshot = snapshot;
      existing.updated_at = now;
    } else {
      existing = {
        id: generateProjectId(),
        name: name,
        created_at: now,
        updated_at: now,
        snapshot: snapshot,
      };
      projects.push(existing);
      activeProjectId = existing.id;
    }

    const trimmed = sortProjects(projects).slice(0, PROJECT_MAX_ITEMS);
    const localSaved = saveStoredProjects(trimmed);

    activeProjectId = existing.id;
    renderProjectList();
    $projectName.val(name);
    setProjectStatus(localSaved ? 'Project saved locally. Syncing server…' : 'Project saved in memory. Syncing server…', 'ok');

    syncProjectsToServer(trimmed, { refreshList: true })
      .done(function () {
        setProjectStatus('Project saved.', 'ok');
      })
      .fail(function (error) {
        const syncError = error && error.message
          ? error.message.toString()
          : getAjaxErrorMessage(error, 'Server sync failed.');
        const prefix = localSaved ? 'Saved locally only. ' : 'Saved in memory only. ';
        setProjectStatus(prefix + syncError, 'error');
      });

    return true;
  }

  function loadSelectedProject() {
    const selectedId = ($projectList.val() || activeProjectId || '').toString();
    if (!selectedId) {
      setProjectStatus('Select a project to load.', 'error');
      return;
    }

    const project = getProjectById(selectedId);
    if (!project || !project.snapshot) {
      setProjectStatus('Project not found.', 'error');
      return;
    }

    activeProjectId = selectedId;
    $projectName.val(normalizeProjectName(project.name || ''));
    applySnapshot(project.snapshot);
    renderProjectList();
  }

  function deleteSelectedProject() {
    const selectedId = ($projectList.val() || activeProjectId || '').toString();
    if (!selectedId) {
      setProjectStatus('Select a project to delete.', 'error');
      return;
    }

    const project = getProjectById(selectedId);
    if (!project) {
      setProjectStatus('Project not found.', 'error');
      return;
    }

    const confirmDelete = window.confirm('Delete project "' + normalizeProjectName(project.name || 'Project') + '"?');
    if (!confirmDelete) {
      return;
    }

    const nextProjects = getStoredProjects().filter(function (item) {
      return (item && item.id ? item.id : '').toString() !== selectedId;
    });
    const localSaved = saveStoredProjects(nextProjects);

    activeProjectId = '';
    $projectName.val('');
    renderProjectList();
    setProjectStatus(localSaved ? 'Project deleted locally. Syncing server…' : 'Project deleted in memory. Syncing server…', 'ok');

    syncProjectsToServer(nextProjects, { refreshList: true })
      .done(function () {
        setProjectStatus('Project deleted.', 'ok');
      })
      .fail(function (error) {
        const syncError = error && error.message
          ? error.message.toString()
          : getAjaxErrorMessage(error, 'Server sync failed.');
        const prefix = localSaved ? 'Deleted locally only. ' : 'Deleted in memory only. ';
        setProjectStatus(prefix + syncError, 'error');
      });
  }

  function downloadJsonFile(content, fileName) {
    const blob = new Blob([content], { type: 'application/json;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const anchor = document.createElement('a');
    anchor.href = url;
    anchor.download = fileName;
    document.body.appendChild(anchor);
    anchor.click();
    window.setTimeout(function () {
      URL.revokeObjectURL(url);
      if (anchor && anchor.parentNode) {
        anchor.parentNode.removeChild(anchor);
      }
    }, 100);
  }

  function exportSelectedProject() {
    const selectedId = ($projectList.val() || activeProjectId || '').toString();
    const project = selectedId ? getProjectById(selectedId) : null;
    const fallbackName = normalizeProjectName($projectName.val()) || 'visualizer-project';
    const exportProject = project || {
      id: generateProjectId(),
      name: fallbackName,
      created_at: Date.now(),
      updated_at: Date.now(),
      snapshot: buildCurrentSnapshot(),
    };

    const payload = {
      type: 'cavinx_auth_visualizer_project',
      exported_at: new Date().toISOString(),
      plugin_version: pluginVersion,
      project: exportProject,
    };
    const safeName = normalizeProjectName(exportProject.name || fallbackName).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') || 'visualizer-project';
    const stamp = new Date().toISOString().slice(0, 19).replace(/[-:T]/g, '');
    downloadJsonFile(JSON.stringify(payload, null, 2), safeName + '-' + stamp + '.json');
    setProjectStatus('Project exported.', 'ok');
  }

  function importProjectsFromPayload(payload) {
    if (!payload || typeof payload !== 'object') {
      setProjectStatus('Invalid import file.', 'error');
      return false;
    }

    const storedProjects = getStoredProjects();
    const byId = {};
    storedProjects.forEach(function (project) {
      if (project && project.id) {
        byId[String(project.id)] = project;
      }
    });

    let importedCount = 0;

    function pushProject(projectLike) {
      if (!projectLike || typeof projectLike !== 'object') {
        return;
      }
      const name = normalizeProjectName(projectLike.name || '');
      if (!name) {
        return;
      }
      const rawSnapshot = projectLike.snapshot && typeof projectLike.snapshot === 'object'
        ? projectLike.snapshot
        : {
            scene: projectLike.scene || {},
            layers: projectLike.layers || [],
            slides: projectLike.slides || [],
            active_slide_id: projectLike.active_slide_id || '',
          };
      const snapshot = sanitizeSnapshotObject(rawSnapshot);
      const id = (projectLike.id || generateProjectId()).toString();
      const now = Date.now();
      byId[id] = {
        id: id,
        name: name,
        created_at: Number(projectLike.created_at || now),
        updated_at: Number(projectLike.updated_at || now),
        snapshot: snapshot,
      };
      importedCount += 1;
      activeProjectId = id;
    }

    if (Array.isArray(payload.projects)) {
      payload.projects.forEach(pushProject);
    } else if (payload.project && typeof payload.project === 'object') {
      pushProject(payload.project);
    } else if (payload.scene || payload.layers || payload.slides || payload.snapshot) {
      pushProject({
        id: payload.id || generateProjectId(),
        name: payload.name || normalizeProjectName($projectName.val()) || 'Imported project',
        created_at: payload.created_at || Date.now(),
        updated_at: payload.updated_at || Date.now(),
        snapshot: payload.snapshot || {
          scene: payload.scene,
          layers: payload.layers,
          slides: payload.slides,
          active_slide_id: payload.active_slide_id,
        },
      });
    }

    if (!importedCount) {
      setProjectStatus('No valid project found in file.', 'error');
      return false;
    }

    const nextProjects = sortProjects(Object.keys(byId).map(function (id) {
      return byId[id];
    })).slice(0, PROJECT_MAX_ITEMS);
    const localSaved = saveStoredProjects(nextProjects);

    renderProjectList();
    const loaded = activeProjectId ? getProjectById(activeProjectId) : null;
    if (loaded && loaded.snapshot) {
      $projectName.val(normalizeProjectName(loaded.name || ''));
      applySnapshot(loaded.snapshot);
    }
    setProjectStatus(
      localSaved
        ? importedCount + ' project(s) imported locally. Syncing server…'
        : importedCount + ' project(s) imported in memory. Syncing server…',
      'ok'
    );

    syncProjectsToServer(nextProjects, { refreshList: true })
      .done(function () {
        setProjectStatus(importedCount + ' project(s) imported.', 'ok');
      })
      .fail(function (error) {
        const syncError = error && error.message
          ? error.message.toString()
          : getAjaxErrorMessage(error, 'Server sync failed.');
        const prefix = localSaved ? 'Imported locally only. ' : 'Imported in memory only. ';
        setProjectStatus(prefix + syncError, 'error');
      });

    return true;
  }

  function getAjaxErrorMessage(xhr, fallback) {
    const defaultMessage = (fallback || 'Request failed.').toString();
    if (!xhr) {
      return defaultMessage;
    }

    const responseJson = xhr.responseJSON;
    if (responseJson && responseJson.data) {
      if (typeof responseJson.data === 'string' && responseJson.data.trim()) {
        return responseJson.data.trim();
      }
      if (responseJson.data.message && responseJson.data.message.toString().trim()) {
        return responseJson.data.message.toString().trim();
      }
    }

    if (xhr.statusText && xhr.statusText.toString().trim()) {
      return xhr.statusText.toString().trim();
    }

    return defaultMessage;
  }

  function importProjectsFromZipFile(file, fileInput) {
    if (!file) {
      return;
    }

    if (!ajaxUrl || !importZipNonce) {
      setProjectStatus('ZIP import is not configured in admin.', 'error');
      if (fileInput) {
        fileInput.value = '';
      }
      return;
    }

    const formData = new FormData();
    formData.append('action', importZipAction);
    formData.append('nonce', importZipNonce);
    formData.append('import_zip', file, file.name || 'import.zip');

    setProjectStatus('Importing ZIP…', 'ok');

    $.ajax({
      url: ajaxUrl,
      type: 'POST',
      data: formData,
      dataType: 'json',
      processData: false,
      contentType: false,
    })
      .done(function (response) {
        if (!response || response.success !== true || !response.data || !response.data.payload) {
          const message = response && response.data && response.data.message
            ? response.data.message.toString()
            : 'Import failed: invalid ZIP payload.';
          setProjectStatus(message, 'error');
          return;
        }

        const imported = importProjectsFromPayload(response.data.payload);
        if (!imported) {
          return;
        }

        if (response.data.message) {
          setProjectStatus(response.data.message.toString(), 'ok');
        }
      })
      .fail(function (xhr) {
        setProjectStatus(getAjaxErrorMessage(xhr, 'Import failed: unable to process ZIP.'), 'error');
      })
      .always(function () {
        if (fileInput) {
          fileInput.value = '';
        }
      });
  }

  function removeUrlSearchParam(paramName) {
    if (!paramName || typeof URL === 'undefined' || !window.history || typeof window.history.replaceState !== 'function') {
      return;
    }

    try {
      const url = new URL(window.location.href);
      if (!url.searchParams.has(paramName)) {
        return;
      }

      url.searchParams.delete(paramName);
      const nextUrl = url.pathname + (url.search ? url.search : '') + (url.hash || '');
      window.history.replaceState({}, document.title, nextUrl);
    } catch (error) {
      // Ignore URL rewrite failures and keep editor stable.
    }
  }

  function buildBlankModuleSnapshot() {
    const currentScene = getCurrentSceneSnapshot();
    const baseWidth = String(currentScene.stage_w || $stageWidth.val() || '1240');
    const baseHeight = String(currentScene.stage_h || $stageHeight.val() || '768');
    const slideSnapshot = {
      scene: sanitizeSnapshotScene({
        bg_image: '',
        card_align: 'center',
        title: '',
        subtitle: '',
        footer_text: '',
        show_layers: 1,
        stage_w: baseWidth,
        stage_h: baseHeight,
      }),
      layers: sanitizeSnapshotLayers([
        {
          id: makeLayerId(),
          name: 'Layer 1',
          image: '',
          x: '50%',
          y: '50%',
          w: '36%',
          z: '2',
          opacity: '1',
          range: '24px',
          start: '0s',
          duration: '16s',
          float: 1,
          hidden: 0,
          locked: 0,
          accent: TIMELINE_DEFAULT_ACCENT,
          accent_enabled: 0,
          anim_effect: ANIMATION_DEFAULTS.effect,
          anim_direction: ANIMATION_DEFAULTS.direction,
          anim_speed: ANIMATION_DEFAULTS.speed,
          anim_easing: ANIMATION_DEFAULTS.easing,
          anim_delay: ANIMATION_DEFAULTS.delay,
          anim_duration: ANIMATION_DEFAULTS.duration,
        },
      ]),
    };
    const firstSlideId = generateSlideId();
    return sanitizeSnapshotObject({
      scene: slideSnapshot.scene,
      layers: slideSnapshot.layers,
      slides: [
        {
          id: firstSlideId,
          name: 'Slide 1',
          visible: 1,
          snapshot: slideSnapshot,
        },
      ],
      active_slide_id: firstSlideId,
    });
  }

  function handleInitialModuleAction() {
    if (initialModuleActionHandled || !initialModuleAction) {
      return;
    }

    initialModuleActionHandled = true;
    const action = initialModuleAction;

    if (action === 'new_blank' || action === 'blank') {
      applySnapshot(buildBlankModuleSnapshot());
      activeProjectId = '';
      if ($projectName.length) {
        $projectName.val('');
      }
      renderProjectList();
      closeProjectsMenu();
      setProjectStatus('Blank module ready. Save it as a new project when ready.', 'ok');
      removeUrlSearchParam('cavinx_module_action');
      return;
    }

    if (action === 'from_template' || action === 'template') {
      openProjectsMenu();
      renderProjectList();
      if ($projectSearch.length) {
        window.setTimeout(function () {
          $projectSearch.trigger('focus').trigger('select');
        }, 80);
      }
      const hasProjects = getStoredProjects().length > 0;
      if (hasProjects) {
        setProjectStatus('Template mode: select a saved project, then click Load.', 'ok');
      } else {
        setProjectStatus('No template found. Save a project first, then reuse it here.', 'error');
      }
      removeUrlSearchParam('cavinx_module_action');
      return;
    }

    if (action === 'manual_import' || action === 'import') {
      openProjectsMenu();
      renderProjectList();
      setProjectStatus('Import mode: click Import and select a JSON or ZIP module file.', 'ok');
      if ($projectImport.length) {
        window.setTimeout(function () {
          $projectImport.trigger('focus');
        }, 80);
      }
      removeUrlSearchParam('cavinx_module_action');
      return;
    }

    removeUrlSearchParam('cavinx_module_action');
  }

  function isRenameModalOpen() {
    if (!$renameModal.length) {
      return false;
    }
    return !$renameModal.is('[hidden]');
  }

  function closeRenameLayerModal(options) {
    if (!$renameModal.length) {
      return;
    }

    const opts = options || {};
    $renameModal.attr('hidden', 'hidden').attr('aria-hidden', 'true');

    if (opts.restoreFocus !== false && $quickToolsToggle.length) {
      $quickToolsToggle.trigger('focus');
    }
  }

  function openRenameLayerModal() {
    if (!$renameModal.length || !$renameInput.length) {
      return false;
    }

    const $selected = getSelectedRow();
    if (!$selected.length || $selected.find('.cavinx-auth-layer-locked').is(':checked')) {
      return false;
    }

    const currentName = (getField($selected, 'name').val() || 'Layer').toString();
    $renameInput.val(currentName);
    $renameModal.removeAttr('hidden').attr('aria-hidden', 'false');
    closeQuickTools();

    window.setTimeout(function () {
      $renameInput.trigger('focus').trigger('select');
    }, 20);

    return true;
  }

  function submitRenameLayerModal() {
    if (!$renameInput.length) {
      return;
    }

    const nextNameRaw = ($renameInput.val() || '').toString().trim();
    const nextName = nextNameRaw || 'Layer';
    const renamed = applyQuickLayerChange(function ($row) {
      getField($row, 'name').val(nextName);
    });

    if (renamed) {
      closeRenameLayerModal();
    }
  }

  function syncGuidesQuickToolLabel() {
    if (!$quickToolsMenu.length || !$stage.length) {
      return;
    }

    const $btn = $quickToolsMenu.find('[data-action="toggle-guides"]').first();
    if (!$btn.length) {
      return;
    }

    const guidesHidden = $stage.hasClass('cavinx-auth-stage-no-guides');
    const labelOn = ($btn.attr('data-label-on') || 'Hide Guides').toString();
    const labelOff = ($btn.attr('data-label-off') || 'Show Guides').toString();
    const label = guidesHidden ? labelOff : labelOn;
    const $label = $btn.find('.cavinx-auth-quicktool-label').first();

    if ($label.length) {
      $label.text(label);
    } else {
      $btn.text(label);
    }
  }

  function syncQuickToolAvailability() {
    if (!$quickToolsMenu.length) {
      return;
    }

    const $selected = getSelectedRow();
    const editable = !!($selected.length && !$selected.find('.cavinx-auth-layer-locked').is(':checked'));
    const rowDependentActions = [
      'center-layer',
      'reset-layer',
      'rename-layer',
      'layer-forward',
      'layer-backward',
    ];

    rowDependentActions.forEach(function (actionName) {
      $quickToolsMenu.find('[data-action="' + actionName + '"]').prop('disabled', !editable);
    });
  }

  function applyQuickLayerChange(mutateFn) {
    const $selected = getSelectedRow();
    if (!$selected.length || $selected.find('.cavinx-auth-layer-locked').is(':checked')) {
      return false;
    }

    mutateFn($selected);
    updateRowState($selected);
    renderPreview();
    setRowSelected($selected);
    return true;
  }

  function runQuickToolAction(action) {
    if (!action) {
      return;
    }

    if (action === 'center-layer') {
      applyQuickLayerChange(function ($row) {
        getField($row, 'x').val('50%');
        getField($row, 'y').val('50%');
      });
      return;
    }

    if (action === 'reset-layer') {
      applyQuickLayerChange(function ($row) {
        getField($row, 'w').val('36%');
        getField($row, 'opacity').val('1');
        getField($row, 'range').val('24px');
        getField($row, 'start').val('0s');
        getField($row, 'duration').val('16s');
        getField($row, 'float').prop('checked', true);
      });
      return;
    }

    if (action === 'rename-layer') {
      openRenameLayerModal();
      return;
    }

    if (action === 'layer-forward') {
      applyQuickLayerChange(function ($row) {
        const currentZ = parseInt((getField($row, 'z').val() || '0').toString(), 10);
        const nextZ = Number.isFinite(currentZ) ? currentZ + 1 : 1;
        getField($row, 'z').val(String(nextZ));
      });
      return;
    }

    if (action === 'layer-backward') {
      applyQuickLayerChange(function ($row) {
        const currentZ = parseInt((getField($row, 'z').val() || '0').toString(), 10);
        const safeZ = Number.isFinite(currentZ) ? currentZ : 0;
        getField($row, 'z').val(String(Math.max(0, safeZ - 1)));
      });
      return;
    }

    if (action === 'toggle-guides') {
      if ($stage.length) {
        $stage.toggleClass('cavinx-auth-stage-no-guides');
        syncGuidesQuickToolLabel();
      }
      return;
    }

    if (action === 'toggle-advanced-table') {
      if ($advancedTableDetails.length) {
        const nextOpen = !$advancedTableDetails.prop('open');
        $advancedTableDetails.prop('open', nextOpen);
        if (nextOpen) {
          const topOffset = Math.max(0, (($advancedTableDetails.offset() || {}).top || 0) - 80);
          window.scrollTo({ top: topOffset, behavior: 'smooth' });
        }
      }
    }
  }

  function hasOpenContextMenu() {
    return !!($contextMenuRoot.length && !$contextMenuRoot.is('[hidden]'));
  }

  function getActiveContextMenu() {
    if (!hasOpenContextMenu()) {
      return $();
    }
    if (contextMenuState.menu === 'scene') {
      return $contextMenuScene;
    }
    return $contextMenuLayer;
  }

  function setContextMenuItemDisabled($menu, action, disabled) {
    const $item = $menu.find('.cavinx-auth-context-menu__item[data-action="' + action + '"]');
    if (!$item.length) {
      return;
    }
    $item.prop('disabled', !!disabled);
    $item.attr('aria-disabled', disabled ? 'true' : 'false');
    $item.toggleClass('is-disabled', !!disabled);
  }

  function setContextMenuItemText($menu, action, text) {
    const $item = $menu.find('.cavinx-auth-context-menu__item[data-action="' + action + '"]');
    if (!$item.length) {
      return;
    }
    $item.text((text || '').toString());
  }

  function getContextLayerRow() {
    const id = (contextMenuState.layerId || selectedLayerId || '').toString();
    if (!id) {
      return $();
    }
    return getRowById(id);
  }

  function closeContextMenu() {
    if (!$contextMenuRoot.length) {
      return;
    }
    $contextMenuLayer.attr('hidden', 'hidden');
    $contextMenuScene.attr('hidden', 'hidden');
    $contextMenuRoot.attr('hidden', 'hidden').attr('aria-hidden', 'true');
    contextMenuState.menu = '';
  }

  function getContextFocusableItems($menu) {
    if (!$menu || !$menu.length) {
      return $();
    }
    return $menu.find('.cavinx-auth-context-menu__item').filter(function () {
      const $item = $(this);
      return !$item.prop('disabled') && $item.attr('aria-disabled') !== 'true';
    });
  }

  function focusContextMenuItemByIndex($menu, index) {
    const $items = getContextFocusableItems($menu);
    if (!$items.length) {
      return;
    }
    const safeIndex = clamp(index, 0, $items.length - 1);
    $items.eq(safeIndex).trigger('focus');
  }

  function getClampedContextMenuPosition($menu, clientX, clientY) {
    const viewportWidth = Math.max(0, window.innerWidth || document.documentElement.clientWidth || 0);
    const viewportHeight = Math.max(0, window.innerHeight || document.documentElement.clientHeight || 0);
    const menuWidth = Math.max(0, Math.round($menu.outerWidth() || 0));
    const menuHeight = Math.max(0, Math.round($menu.outerHeight() || 0));
    const edge = 8;

    let left = Number(clientX) || 0;
    let top = Number(clientY) || 0;

    left = Math.min(left, Math.max(edge, viewportWidth - menuWidth - edge));
    top = Math.min(top, Math.max(edge, viewportHeight - menuHeight - edge));
    left = Math.max(edge, left);
    top = Math.max(edge, top);

    return { left, top };
  }

  function syncLayerContextMenuState() {
    if (!$contextMenuLayer.length) {
      return;
    }

    const $row = getContextLayerRow();
    const hasLayer = !!$row.length;
    const isLocked = hasLayer && $row.find('.cavinx-auth-layer-locked').is(':checked');
    const isHidden = hasLayer && $row.find('.cavinx-auth-layer-hidden').is(':checked');

    setContextMenuItemDisabled($contextMenuLayer, 'duplicate-layer', !hasLayer);
    setContextMenuItemDisabled($contextMenuLayer, 'delete-layer', !hasLayer || isLocked);
    setContextMenuItemDisabled($contextMenuLayer, 'rename-layer', !hasLayer || isLocked);
    setContextMenuItemDisabled($contextMenuLayer, 'toggle-lock', !hasLayer);
    setContextMenuItemDisabled($contextMenuLayer, 'toggle-hidden', !hasLayer || isLocked);
    setContextMenuItemDisabled($contextMenuLayer, 'set-layer-color', !hasLayer || isLocked);
    setContextMenuItemDisabled($contextMenuLayer, 'copy-animation', !hasLayer);
    setContextMenuItemDisabled($contextMenuLayer, 'paste-animation', !hasLayer || isLocked || !animationClipboard);
    setContextMenuItemDisabled($contextMenuLayer, 'reset-animation', !hasLayer || isLocked);

    setContextMenuItemText($contextMenuLayer, 'toggle-lock', hasLayer && isLocked ? 'Unlock layer' : 'Lock layer');
    setContextMenuItemText($contextMenuLayer, 'toggle-hidden', hasLayer && isHidden ? 'Show layer' : 'Hide layer');
  }

  function syncSceneContextMenuState() {
    if (!$contextMenuScene.length) {
      return;
    }

    const guidesHidden = $stage.hasClass('cavinx-auth-stage-no-guides');
    setContextMenuItemText($contextMenuScene, 'toggle-grid', guidesHidden ? 'Show grid' : 'Hide grid');
    setContextMenuItemText($contextMenuScene, 'toggle-snap', snapEnabled ? 'Disable snap' : 'Enable snap');
    setContextMenuItemDisabled($contextMenuScene, 'paste-layer', !layerClipboard);
  }

  function openContextMenu(menuType, event, options) {
    if (!$contextMenuRoot.length) {
      return;
    }

    const type = menuType === 'scene' ? 'scene' : 'layer';
    const opts = options || {};
    const $menu = type === 'scene' ? $contextMenuScene : $contextMenuLayer;
    if (!$menu.length) {
      return;
    }

    closeQuickTools();
    if (inlineRenameLayerId) {
      finishInlineLayerRename(true);
    }

    if (type === 'scene') {
      if (typeof opts.cursorX === 'number' && typeof opts.cursorY === 'number') {
        contextMenuState.cursorX = clamp(opts.cursorX, 0, 100);
        contextMenuState.cursorY = clamp(opts.cursorY, 0, 100);
      } else {
        const cursor = getStageCursorPercentFromPointer(event);
        contextMenuState.cursorX = cursor.x;
        contextMenuState.cursorY = cursor.y;
      }
      contextMenuState.layerId = '';
    } else {
      contextMenuState.layerId = (opts.layerId || selectedLayerId || '').toString();
    }

    contextMenuState.menu = type;
    contextMenuState.clientX = Number(event.clientX) || 0;
    contextMenuState.clientY = Number(event.clientY) || 0;

    $contextMenuLayer.attr('hidden', 'hidden');
    $contextMenuScene.attr('hidden', 'hidden');
    $menu.removeAttr('hidden');
    $contextMenuRoot.removeAttr('hidden').attr('aria-hidden', 'false');

    if (type === 'scene') {
      syncSceneContextMenuState();
    } else {
      syncLayerContextMenuState();
    }

    $menu.css({ left: '0px', top: '0px', visibility: 'hidden' });
    const pos = getClampedContextMenuPosition($menu, contextMenuState.clientX, contextMenuState.clientY);
    $menu.css({ left: pos.left + 'px', top: pos.top + 'px', visibility: 'visible' });

    window.setTimeout(function () {
      focusContextMenuItemByIndex($menu, 0);
    }, 0);
  }

  function copyLayerToClipboard($row) {
    if (!$row || !$row.length) {
      return false;
    }
    const payload = extractLayerData($row);
    if (!payload) {
      return false;
    }
    layerClipboard = payload;
    return true;
  }

  function toggleStageGrid() {
    if (!$stage.length) {
      return;
    }
    $stage.toggleClass('cavinx-auth-stage-no-guides');
    syncGuidesQuickToolLabel();
  }

  function runContextMenuAction(action) {
    const actionName = (action || '').toString();
    if (!actionName) {
      return;
    }

    const $row = getContextLayerRow();
    const hasLayer = !!$row.length;

    if (actionName === 'add-layer') {
      addRow();
      return;
    }

    if (actionName === 'duplicate-layer') {
      if (!hasLayer) {
        return;
      }
      copyLayerToClipboard($row);
      setRowSelected($row);
      duplicateSelectedRow();
      return;
    }

    if (actionName === 'delete-layer') {
      if (!hasLayer || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
        return;
      }
      const layerName = (getField($row, 'name').val() || 'Layer').toString().trim() || 'Layer';
      if (!window.confirm('Delete layer "' + layerName + '"?')) {
        return;
      }
      setRowSelected($row);
      deleteSelectedRow();
      return;
    }

    if (actionName === 'rename-layer') {
      if (!hasLayer || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
        return;
      }
      setRowSelected($row);
      startInlineLayerRename(getLayerId($row), 'timeline');
      return;
    }

    if (actionName === 'toggle-lock') {
      if (!hasLayer) {
        return;
      }
      const $locked = getField($row, 'locked');
      $locked.prop('checked', !$locked.is(':checked'));
      updateRowState($row);
      setRowSelected($row);
      renderPreview();
      return;
    }

    if (actionName === 'toggle-hidden') {
      if (!hasLayer || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
        return;
      }
      const $hidden = getField($row, 'hidden');
      $hidden.prop('checked', !$hidden.is(':checked'));
      updateRowState($row);
      setRowSelected($row);
      renderPreview();
      return;
    }

    if (actionName === 'set-layer-color') {
      if (!hasLayer || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
        return;
      }
      const layerId = getLayerId($row);
      const accentState = getLayerAccentState($row);
      setLayerAccentState($row, accentState.accent, true);
      openTimelineAccentLayerId = layerId;
      updateRowState($row);
      setRowSelected($row);
      renderPreview();
      return;
    }

    if (actionName === 'copy-animation') {
      if (!hasLayer) {
        return;
      }
      animationClipboard = getAnimationSettingsFromRow($row);
      return;
    }

    if (actionName === 'paste-animation') {
      if (!hasLayer || $row.find('.cavinx-auth-layer-locked').is(':checked') || !animationClipboard) {
        return;
      }
      applyAnimationSettingsToRow($row, animationClipboard);
      updateRowState($row);
      setRowSelected($row);
      renderPreview();
      return;
    }

    if (actionName === 'reset-animation') {
      if (!hasLayer || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
        return;
      }
      resetAnimationSettingsForRow($row);
      updateRowState($row);
      setRowSelected($row);
      renderPreview();
      return;
    }

    if (actionName === 'add-layer-at-cursor') {
      addLayerAtPercent(contextMenuState.cursorX, contextMenuState.cursorY, null);
      return;
    }

    if (actionName === 'paste-layer') {
      if (!layerClipboard) {
        return;
      }
      addLayerAtPercent(contextMenuState.cursorX, contextMenuState.cursorY, layerClipboard);
      return;
    }

    if (actionName === 'toggle-grid') {
      toggleStageGrid();
      return;
    }

    if (actionName === 'toggle-snap') {
      snapEnabled = !snapEnabled;
    }
  }

  function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
  }

  function normalizeZoomPercent(value, fallback) {
    const fallbackValue = Number.isFinite(fallback) ? fallback : 100;
    const parsed = parseFloat((value || '').toString());
    if (!Number.isFinite(parsed)) {
      return clamp(Math.round(fallbackValue), STAGE_ZOOM_MIN_PERCENT, STAGE_ZOOM_MAX_PERCENT);
    }

    const stepped = Math.round(parsed / STAGE_ZOOM_STEP_PERCENT) * STAGE_ZOOM_STEP_PERCENT;
    return clamp(Math.round(stepped), STAGE_ZOOM_MIN_PERCENT, STAGE_ZOOM_MAX_PERCENT);
  }

  function captureStageViewportAnchor() {
    const $wrap = $stage.closest('.cavinx-auth-layers-stage-wrap');
    if (!$wrap.length) {
      return null;
    }

    const wrapEl = $wrap[0];
    const scrollWidth = Math.max(1, wrapEl.scrollWidth || 1);
    const scrollHeight = Math.max(1, wrapEl.scrollHeight || 1);
    const centerX = (wrapEl.scrollLeft || 0) + (wrapEl.clientWidth || 0) / 2;
    const centerY = (wrapEl.scrollTop || 0) + (wrapEl.clientHeight || 0) / 2;

    return {
      ratioX: clamp(centerX / scrollWidth, 0, 1),
      ratioY: clamp(centerY / scrollHeight, 0, 1),
    };
  }

  function restoreStageViewportAnchor(anchor) {
    if (!anchor) {
      return;
    }

    const $wrap = $stage.closest('.cavinx-auth-layers-stage-wrap');
    if (!$wrap.length) {
      return;
    }

    const wrapEl = $wrap[0];
    const scrollWidth = Math.max(1, wrapEl.scrollWidth || 1);
    const scrollHeight = Math.max(1, wrapEl.scrollHeight || 1);
    const clientWidth = Math.max(1, wrapEl.clientWidth || 1);
    const clientHeight = Math.max(1, wrapEl.clientHeight || 1);
    const maxScrollLeft = Math.max(0, scrollWidth - clientWidth);
    const maxScrollTop = Math.max(0, scrollHeight - clientHeight);
    const targetCenterX = clamp((anchor.ratioX || 0.5) * scrollWidth, 0, scrollWidth);
    const targetCenterY = clamp((anchor.ratioY || 0.5) * scrollHeight, 0, scrollHeight);

    wrapEl.scrollLeft = clamp(targetCenterX - clientWidth / 2, 0, maxScrollLeft);
    wrapEl.scrollTop = clamp(targetCenterY - clientHeight / 2, 0, maxScrollTop);
  }

  function getNiceRulerStep(rawStep) {
    const safeRaw = Math.max(1, Number(rawStep) || 1);
    const exponent = Math.floor(Math.log10(safeRaw));
    const base = Math.pow(10, exponent);
    const fraction = safeRaw / base;
    let niceFraction = 1;

    if (fraction > 1 && fraction <= 2) {
      niceFraction = 2;
    } else if (fraction > 2 && fraction <= 5) {
      niceFraction = 5;
    } else if (fraction > 5) {
      niceFraction = 10;
    }

    return Math.max(1, Math.round(niceFraction * base));
  }

  function getStageRulerStepConfig() {
    const safeScale = Math.max(0.05, Number(stageRenderScale) || 1);
    const targetMinorScreenPx = 14;
    const targetMajorScreenPx = 90;
    const minor = getNiceRulerStep(targetMinorScreenPx / safeScale);
    const major = Math.max(minor, getNiceRulerStep(targetMajorScreenPx / safeScale));
    let mid = Math.round(major / 2);
    if (mid <= 0) {
      mid = minor;
    }
    mid = Math.max(minor, Math.round(mid / minor) * minor);

    return {
      minor: minor,
      mid: mid,
      major: major,
    };
  }

  function updateZoomControlsUi() {
    const normalized = normalizeZoomPercent(stageZoomPercent, 100);
    stageZoomPercent = normalized;

    if ($zoomInput.length) {
      $zoomInput.val(String(normalized));
    }

    if ($zoomRange.length) {
      $zoomRange.val(String(normalized));
    }

    if ($zoomFitButton.length) {
      const isFit = Math.abs(normalized - 100) < 0.5;
      $zoomFitButton.toggleClass('is-active', isFit);
      $zoomFitButton.attr('aria-pressed', isFit ? 'true' : 'false');
    }
  }

  function setStageZoomPercent(value, options) {
    const opts = options || {};
    const nextZoom = normalizeZoomPercent(value, stageZoomPercent);
    const changed = Math.abs(nextZoom - stageZoomPercent) > 0.01;
    const viewportAnchor = captureStageViewportAnchor();

    stageZoomPercent = nextZoom;
    updateZoomControlsUi();

    if (opts.skipRender) {
      return;
    }

    if (changed || opts.forceRender) {
      renderPreview();
      window.requestAnimationFrame(function () {
        restoreStageViewportAnchor(viewportAnchor);
      });
    }
  }

  function extractLayerData($row) {
    if (!$row || !$row.length) {
      return null;
    }

    const payload = {};
    ['name', 'type', 'image', 'x', 'y', 'w', 'z', 'opacity', 'range', 'start', 'duration', 'accent', 'anim_effect', 'anim_direction', 'anim_speed', 'anim_easing', 'anim_delay', 'anim_duration'].forEach(function (key) {
      payload[key] = (getField($row, key).val() || '').toString();
    });
    payload.type = normalizeLayerType(payload.type, DEFAULT_LAYER_TYPE);
    ['float', 'hidden', 'locked', 'accent_enabled'].forEach(function (key) {
      payload[key] = !!getField($row, key).is(':checked');
    });
    return payload;
  }

  function applyLayerDataToRow($row, payload) {
    if (!$row || !$row.length || !payload || typeof payload !== 'object') {
      return;
    }

    ['name', 'type', 'image', 'x', 'y', 'w', 'z', 'opacity', 'range', 'start', 'duration', 'accent', 'anim_effect', 'anim_direction', 'anim_speed', 'anim_easing', 'anim_delay', 'anim_duration'].forEach(function (key) {
      if (Object.prototype.hasOwnProperty.call(payload, key)) {
        const nextValue = key === 'type'
          ? normalizeLayerType(payload[key], DEFAULT_LAYER_TYPE)
          : (payload[key] || '').toString();
        getField($row, key).val(nextValue);
      }
    });
    ['float', 'hidden', 'locked', 'accent_enabled'].forEach(function (key) {
      if (Object.prototype.hasOwnProperty.call(payload, key)) {
        getField($row, key).prop('checked', !!payload[key]);
      }
    });
  }

  function getAnimationSettingsFromRow($row) {
    if (!$row || !$row.length) {
      return null;
    }

    return {
      anim_effect: normalizeAnimationChoice('effect', getField($row, 'anim_effect').val()),
      anim_direction: normalizeAnimationChoice('direction', getField($row, 'anim_direction').val()),
      anim_speed: normalizeAnimationChoice('speed', getField($row, 'anim_speed').val()),
      anim_easing: normalizeAnimationChoice('easing', getField($row, 'anim_easing').val()),
      anim_delay: normalizeAnimationTime(getField($row, 'anim_delay').val(), ANIMATION_DEFAULTS.delay),
      anim_duration: normalizeAnimationTime(getField($row, 'anim_duration').val(), ANIMATION_DEFAULTS.duration),
    };
  }

  function applyAnimationSettingsToRow($row, payload) {
    if (!$row || !$row.length || !payload || typeof payload !== 'object') {
      return;
    }

    getField($row, 'anim_effect').val(normalizeAnimationChoice('effect', payload.anim_effect));
    getField($row, 'anim_direction').val(normalizeAnimationChoice('direction', payload.anim_direction));
    getField($row, 'anim_speed').val(normalizeAnimationChoice('speed', payload.anim_speed));
    getField($row, 'anim_easing').val(normalizeAnimationChoice('easing', payload.anim_easing));
    getField($row, 'anim_delay').val(normalizeAnimationTime(payload.anim_delay, ANIMATION_DEFAULTS.delay));
    getField($row, 'anim_duration').val(normalizeAnimationTime(payload.anim_duration, ANIMATION_DEFAULTS.duration));
  }

  function resetAnimationSettingsForRow($row) {
    if (!$row || !$row.length) {
      return;
    }

    applyAnimationSettingsToRow($row, {
      anim_effect: ANIMATION_DEFAULTS.effect,
      anim_direction: ANIMATION_DEFAULTS.direction,
      anim_speed: ANIMATION_DEFAULTS.speed,
      anim_easing: ANIMATION_DEFAULTS.easing,
      anim_delay: ANIMATION_DEFAULTS.delay,
      anim_duration: ANIMATION_DEFAULTS.duration,
    });
  }

  function getStageCursorPercentFromPointer(event) {
    if (!$stage.length || !$stage[0]) {
      return { x: 50, y: 50 };
    }

    const rect = $stage[0].getBoundingClientRect();
    if (!rect || !rect.width || !rect.height) {
      return { x: 50, y: 50 };
    }

    const px = clamp(((event.clientX - rect.left) / rect.width) * 100, 0, 100);
    const py = clamp(((event.clientY - rect.top) / rect.height) * 100, 0, 100);
    return { x: px, y: py };
  }

  function snapStagePercent(value, axis) {
    const safe = clamp(Number(value) || 0, 0, 100);
    if (!snapEnabled) {
      return safe;
    }
    const step = axis === 'x' ? STAGE_SNAP_STEP_X_PERCENT : STAGE_SNAP_STEP_Y_PERCENT;
    if (!Number.isFinite(step) || step <= 0) {
      return safe;
    }
    return clamp(Math.round(safe / step) * step, 0, 100);
  }

  function addNewRowFromData(payload) {
    const index = getRows().length;
    const html = rowTemplate.replace(/__index__/g, String(index));
    const $row = $(html);
    const safePayload = payload && typeof payload === 'object'
      ? $.extend({}, payload)
      : {};
    safePayload.type = normalizeLayerType(safePayload.type, DEFAULT_LAYER_TYPE);

    applyLayerDataToRow($row, safePayload);
    getField($row, 'type').val(normalizeLayerType(getField($row, 'type').val(), DEFAULT_LAYER_TYPE));

    getField($row, 'id').val(makeLayerId());

    $tbody.append($row);
    updateRowState($row);
    renumberRows();
    renderPreview();
    setRowSelected($row);
    return $row;
  }

  function addLayerAtPercent(xPercent, yPercent, payload) {
    const x = snapStagePercent(xPercent, 'x');
    const y = snapStagePercent(yPercent, 'y');
    const data = payload && typeof payload === 'object'
      ? $.extend({}, payload)
      : {};

    data.x = formatPercent(x);
    data.y = formatPercent(y);
    data.type = normalizeLayerType(data.type, DEFAULT_LAYER_TYPE);
    if (!Object.prototype.hasOwnProperty.call(data, 'locked')) {
      data.locked = false;
    }

    return addNewRowFromData(data);
  }

  function sanitizeHexColor(rawValue) {
    const value = (rawValue || '').toString().trim();
    if (!value) {
      return '';
    }

    const shortMatch = value.match(/^#?([0-9a-f]{3})$/i);
    if (shortMatch) {
      const hex = shortMatch[1].toLowerCase();
      return '#' + hex.split('').map(function (ch) {
        return ch + ch;
      }).join('');
    }

    const longMatch = value.match(/^#?([0-9a-f]{6})$/i);
    if (longMatch) {
      return '#' + longMatch[1].toLowerCase();
    }

    return '';
  }

  function normalizeHexColor(rawValue, fallback) {
    const fromValue = sanitizeHexColor(rawValue);
    if (fromValue) {
      return fromValue;
    }

    const fromFallback = sanitizeHexColor(fallback);
    if (fromFallback) {
      return fromFallback;
    }

    return TIMELINE_DEFAULT_ACCENT;
  }

  function hexToRgb(hexColor) {
    const hex = normalizeHexColor(hexColor, TIMELINE_DEFAULT_ACCENT).slice(1);
    return {
      r: parseInt(hex.slice(0, 2), 16),
      g: parseInt(hex.slice(2, 4), 16),
      b: parseInt(hex.slice(4, 6), 16),
    };
  }

  function getLayerAccentState($row) {
    const $accentField = getField($row, 'accent');
    const $accentEnabledField = getField($row, 'accent_enabled');
    const accent = normalizeHexColor($accentField.length ? $accentField.val() : '', TIMELINE_DEFAULT_ACCENT);
    const enabled = !!($accentEnabledField.length && $accentEnabledField.is(':checked'));

    if ($accentField.length && !$accentField.val()) {
      $accentField.val(accent);
    }

    return {
      accent: accent,
      enabled: enabled,
      $accentField: $accentField,
      $accentEnabledField: $accentEnabledField,
    };
  }

  function setLayerAccentState($row, color, enabled) {
    const state = getLayerAccentState($row);
    const nextColor = normalizeHexColor(color, state.accent || TIMELINE_DEFAULT_ACCENT);
    if (state.$accentField.length) {
      state.$accentField.val(nextColor);
    }
    if (state.$accentEnabledField.length && typeof enabled === 'boolean') {
      state.$accentEnabledField.prop('checked', enabled);
    }
  }

  function applyTimelineSelectionAccent() {
    if (!$timeline.length) {
      return;
    }

    let color = TIMELINE_PLAYHEAD_FALLBACK;
    const $selected = getSelectedRow();
    if ($selected.length) {
      const accentState = getLayerAccentState($selected);
      if (accentState.enabled) {
        color = accentState.accent;
      }
    }

    const rgb = hexToRgb(color);
    $timeline.css('--cavinx-playhead-color', color);
    $timeline.css('--cavinx-playhead-color-rgb', rgb.r + ', ' + rgb.g + ', ' + rgb.b);
  }

  function openNativeColorPicker($picker) {
    if (!$picker || !$picker.length) {
      return;
    }

    const picker = $picker[0];
    if (!picker) {
      return;
    }

    if (typeof picker.showPicker === 'function') {
      try {
        picker.showPicker();
        return;
      } catch (error) {
        // Fall through to click trigger.
      }
    }

    $picker.trigger('click');
  }

  function closeTimelineAccentPalette() {
    openTimelineAccentLayerId = '';
    if ($timeline.length) {
      $timeline
        .find('.cavinx-auth-timeline-accent-palette.is-open')
        .removeClass('is-open is-up')
        .attr('aria-hidden', 'true');
    }
  }

  function updateTimelineAccentPalettePlacement() {
    if (!$timeline.length) {
      return;
    }

    const $rowsViewport = $timeline.find('.cavinx-auth-timeline-rows').first();
    if (!$rowsViewport.length || !$rowsViewport[0]) {
      return;
    }

    const viewportRect = $rowsViewport[0].getBoundingClientRect();
    $rowsViewport.find('.cavinx-auth-timeline-accent-palette.is-open').each(function () {
      const $palette = $(this);
      const $label = $palette.closest('.cavinx-auth-timeline-label');
      if (!$label.length || !$label[0]) {
        return;
      }

      $palette.removeClass('is-up');

      const labelRect = $label[0].getBoundingClientRect();
      const paletteHeight = Math.max(40, $palette.outerHeight() || this.offsetHeight || 80);
      const neededSpace = paletteHeight + 10;
      const spaceBelow = viewportRect.bottom - labelRect.bottom;
      const spaceAbove = labelRect.top - viewportRect.top;
      const shouldOpenUp = spaceBelow < neededSpace && spaceAbove > spaceBelow;

      $palette.toggleClass('is-up', shouldOpenUp);
    });
  }

  function normalizeAnimationChoice(type, rawValue) {
    const key = (type || '').toString();
    const choices = ANIMATION_CHOICES[key] || [];
    const defaultValue = ANIMATION_DEFAULTS[key] || (choices[0] || '');
    const value = (rawValue || '').toString().trim();
    if (choices.indexOf(value) !== -1) {
      return value;
    }
    return defaultValue;
  }

  function normalizeAnimationTime(rawValue, fallback) {
    const fallbackValue = (fallback || '0ms').toString();
    const value = (rawValue || '').toString().trim().toLowerCase();
    if (!value) {
      return fallbackValue;
    }

    const match = value.match(/^(-?(?:\d+|\d*\.\d+))(ms|s)$/i);
    if (!match) {
      return fallbackValue;
    }

    const number = parseFloat(match[1]);
    if (!Number.isFinite(number)) {
      return fallbackValue;
    }

    const unit = (match[2] || 'ms').toLowerCase();
    const normalized = Math.max(0, number);
    const decimals = unit === 's' ? 3 : 0;
    const formatted = normalized.toFixed(decimals).replace(/\.?0+$/, '');
    return formatted + unit;
  }

  function formatAnimationSignature(effect, direction, speed, easing, delay, duration) {
    return [
      effect + ' + ' + direction + ' + ' + speed,
      easing,
      delay + ' / ' + duration
    ].join(' · ');
  }

  function updateAnimationBuilderUi() {
    if (!$animBuilder.length) {
      return;
    }

    const hasSelection = getSelectedRow().length > 0;
    $animBuilder.toggleClass('is-disabled', !hasSelection);

    const effect = normalizeAnimationChoice('effect', inspectorMap.anim_effect.length ? inspectorMap.anim_effect.val() : '');
    const direction = normalizeAnimationChoice('direction', inspectorMap.anim_direction.length ? inspectorMap.anim_direction.val() : '');
    const speed = normalizeAnimationChoice('speed', inspectorMap.anim_speed.length ? inspectorMap.anim_speed.val() : '');
    const easing = normalizeAnimationChoice('easing', inspectorMap.anim_easing.length ? inspectorMap.anim_easing.val() : '');
    const delay = normalizeAnimationTime(inspectorMap.anim_delay.length ? inspectorMap.anim_delay.val() : '', ANIMATION_DEFAULTS.delay);
    const duration = normalizeAnimationTime(inspectorMap.anim_duration.length ? inspectorMap.anim_duration.val() : '', ANIMATION_DEFAULTS.duration);

    if (inspectorMap.anim_effect.length) inspectorMap.anim_effect.val(effect);
    if (inspectorMap.anim_direction.length) inspectorMap.anim_direction.val(direction);
    if (inspectorMap.anim_speed.length) inspectorMap.anim_speed.val(speed);
    if (inspectorMap.anim_easing.length) inspectorMap.anim_easing.val(easing);
    if (inspectorMap.anim_delay.length) inspectorMap.anim_delay.val(delay);
    if (inspectorMap.anim_duration.length) inspectorMap.anim_duration.val(duration);

    $animBuilder.find('.cavinx-auth-anim-btn').removeClass('is-active').attr('aria-pressed', 'false');
    $animBuilder.find('[data-anim-target="effect"][data-anim-value="' + effect + '"]').addClass('is-active').attr('aria-pressed', 'true');
    $animBuilder.find('[data-anim-target="direction"][data-anim-value="' + direction + '"]').addClass('is-active').attr('aria-pressed', 'true');
    $animBuilder.find('[data-anim-target="speed"][data-anim-value="' + speed + '"]').addClass('is-active').attr('aria-pressed', 'true');

    if ($animSignature.length) {
      $animSignature.text(formatAnimationSignature(effect, direction, speed, easing, delay, duration));
    }
  }

  function makeLayerId() {
    return 'layer_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
  }

  function formatPercent(value) {
    return Number(value).toFixed(2).replace(/\.00$/, '') + '%';
  }

  function appendStageRulerTicks($track, axis, sizeUnits, scale) {
    const safeUnits = Math.max(0, Math.round(Number(sizeUnits) || 0));
    const safeScale = Math.max(0.05, Number(scale) || 1);
    const safeSizePx = Math.max(0, Math.round(safeUnits * safeScale));

    if (!$track || !$track.length || safeUnits <= 0 || safeSizePx <= 0) {
      return;
    }

    const isX = axis === 'x';
    const positionProp = isX ? 'left' : 'top';

    function appendTick(valueUnits, isMajor, isMid) {
      const safeUnitValue = clamp(Math.round(valueUnits), 0, safeUnits);
      const safeValue = clamp(Math.round(safeUnitValue * safeScale), 0, safeSizePx);
      const $tick = $('<span class="cavinx-auth-stage-ruler-tick is-' + axis + '"></span>');
      if (isMajor) {
        $tick.addClass('is-major');
      } else if (isMid) {
        $tick.addClass('is-mid');
      }
      $tick.css(positionProp, safeValue + 'px');
      $track.append($tick);
    }

    function appendLabel(valueUnits, extraClass) {
      const safeUnitValue = clamp(Math.round(valueUnits), 0, safeUnits);
      const safeValue = clamp(Math.round(safeUnitValue * safeScale), 0, safeSizePx);
      const $label = $('<span class="cavinx-auth-stage-ruler-label is-' + axis + '"></span>');
      if (extraClass) {
        $label.addClass(extraClass);
      }
      $label.css(positionProp, safeValue + 'px');
      $label.text(String(safeUnitValue));
      $track.append($label);
    }

    const stepConfig = getStageRulerStepConfig();
    const minorStep = Math.max(1, stepConfig.minor || STAGE_RULER_MINOR_STEP);
    const midStep = Math.max(minorStep, stepConfig.mid || STAGE_RULER_MID_STEP);
    const majorStep = Math.max(minorStep, stepConfig.major || STAGE_RULER_MAJOR_STEP);
    let guard = 0;
    const guardLimit = 5000;

    for (let value = 0; value <= safeUnits; value += minorStep) {
      guard += 1;
      if (guard > guardLimit) {
        break;
      }

      const isMajor = value % majorStep === 0;
      const isMid = !isMajor && value % midStep === 0;
      appendTick(value, isMajor, isMid);
      if (isMajor) {
        appendLabel(value, value === 0 ? 'is-origin' : '');
      }
    }

    const remainder = safeUnits % minorStep;
    if (remainder !== 0) {
      appendTick(safeUnits, true, false);
    }

    if (safeUnits % majorStep !== 0) {
      appendLabel(safeUnits, 'is-end');
    }
  }

  function appendStageDimensionIndicator($track, axis, sizeUnits, scale) {
    const safeUnits = Math.max(0, Math.round(Number(sizeUnits) || 0));
    const safeScale = Math.max(0.05, Number(scale) || 1);
    const safeSizePx = Math.max(0, Math.round(safeUnits * safeScale));

    if (!$track || !$track.length || safeUnits <= 0 || safeSizePx <= 0) {
      return;
    }

    const isX = axis === 'x';
    const positionProp = isX ? 'left' : 'top';
    const dimensionLabel = (isX ? 'W' : 'H') + ': ' + String(safeUnits) + 'px';
    const endpointPx = Math.max(0, safeSizePx - 1);

    const $marker = $('<span class="cavinx-auth-stage-ruler-doc-marker is-' + axis + '"></span>');
    $marker.css(positionProp, endpointPx + 'px');
    $marker.attr('title', dimensionLabel);

    const $label = $('<span class="cavinx-auth-stage-ruler-doc-label is-' + axis + '"></span>');
    $label.css(positionProp, endpointPx + 'px');
    $label.text(dimensionLabel);

    $track.append($marker, $label);
  }

  function renderStageRulers() {
    if (!$stage.length || !$stageRulerX.length || !$stageRulerY.length) {
      return;
    }

    const sceneSize = getActiveSceneSize();
    syncStageViewportScale(sceneSize);

    const stageWidth = Math.max(0, Math.round($stage.innerWidth() || 0));
    const stageHeight = Math.max(0, Math.round($stage.innerHeight() || 0));
    const workspaceSize = getStageWorkspaceSize({ w: stageWidth, h: stageHeight });
    const safeScale = Math.max(0.05, Number(stageRenderScale) || 1);
    const scaledWidth = Math.max(1, Math.round(workspaceSize.w * safeScale));
    const scaledHeight = Math.max(1, Math.round(workspaceSize.h * safeScale));

    $stageRulerX.empty();
    $stageRulerY.empty();

    if (stageWidth <= 0 || stageHeight <= 0) {
      return;
    }

    const $xTrack = $('<div class="cavinx-auth-stage-ruler-track is-x"></div>').css('width', scaledWidth + 'px');
    const $yTrack = $('<div class="cavinx-auth-stage-ruler-track is-y"></div>').css('height', scaledHeight + 'px');

    appendStageRulerTicks($xTrack, 'x', workspaceSize.w, safeScale);
    appendStageRulerTicks($yTrack, 'y', workspaceSize.h, safeScale);
    appendStageDimensionIndicator($xTrack, 'x', stageWidth, safeScale);
    appendStageDimensionIndicator($yTrack, 'y', stageHeight, safeScale);

    $stageRulerX.append($xTrack);
    $stageRulerY.append($yTrack);
  }

  function parseCssDimensionToPercent(rawValue, baseSize, fallbackPercent) {
    const value = String(rawValue || '').trim();
    if (!value) {
      return fallbackPercent;
    }

    if (value.endsWith('%')) {
      const parsed = parseFloat(value);
      return Number.isFinite(parsed) ? parsed : fallbackPercent;
    }

    if (value.endsWith('px')) {
      const parsed = parseFloat(value);
      if (!Number.isFinite(parsed) || baseSize <= 0) {
        return fallbackPercent;
      }
      return (parsed / baseSize) * 100;
    }

    const numeric = parseFloat(value);
    return Number.isFinite(numeric) ? numeric : fallbackPercent;
  }

  function parseCssDimensionToPixels(rawValue, baseSize, fallbackPixels) {
    const value = String(rawValue || '').trim();
    if (!value) {
      return fallbackPixels;
    }

    if (value.endsWith('%')) {
      const parsed = parseFloat(value);
      if (!Number.isFinite(parsed) || baseSize <= 0) {
        return fallbackPixels;
      }
      return (parsed / 100) * baseSize;
    }

    if (value.endsWith('px')) {
      const parsed = parseFloat(value);
      return Number.isFinite(parsed) ? parsed : fallbackPixels;
    }

    const numeric = parseFloat(value);
    return Number.isFinite(numeric) ? numeric : fallbackPixels;
  }

  function parseDurationToSeconds(rawValue) {
    const value = String(rawValue || '').trim();
    if (!value) {
      return 0;
    }

    if (value.endsWith('ms')) {
      const ms = parseFloat(value.slice(0, -2));
      return Number.isFinite(ms) ? ms / 1000 : 0;
    }

    if (value.endsWith('s')) {
      const s = parseFloat(value.slice(0, -1));
      return Number.isFinite(s) ? s : 0;
    }

    const minuteMatch = value.match(/^(-?\d*\.?\d+)\s*(m|min|mins|minute|minutes)$/i);
    if (minuteMatch) {
      const minutes = parseFloat(minuteMatch[1]);
      return Number.isFinite(minutes) ? minutes * 60 : 0;
    }

    const hourMatch = value.match(/^(-?\d*\.?\d+)\s*(h|hr|hrs|hour|hours)$/i);
    if (hourMatch) {
      const hours = parseFloat(hourMatch[1]);
      return Number.isFinite(hours) ? hours * 3600 : 0;
    }

    const frameMatch = value.match(/^(-?\d*\.?\d+)\s*(f|fr|frame|frames)$/i);
    if (frameMatch) {
      const frames = parseFloat(frameMatch[1]);
      return Number.isFinite(frames) ? frames / TIMELINE_FPS : 0;
    }

    const direct = parseFloat(value);
    return Number.isFinite(direct) ? direct : 0;
  }

  function snapTimelineSeconds(seconds) {
    const safe = clamp(Number(seconds) || 0, 0, TIMELINE_MAX_SECONDS);
    const snappedFrames = Math.round(safe * TIMELINE_FPS);
    return clamp(snappedFrames / TIMELINE_FPS, 0, TIMELINE_MAX_SECONDS);
  }

  function formatTimelineSecondLabel(seconds) {
    const safe = Math.max(0, Math.round(Number(seconds) || 0));
    if (safe < 60) {
      return safe + 's';
    }

    const mins = Math.floor(safe / 60);
    const remain = safe % 60;
    return mins + ':' + String(remain).padStart(2, '0');
  }

  function formatTimelineDuration(seconds) {
    const safe = Math.max(0, Number(seconds) || 0);
    if (safe <= 0) {
      return 'static';
    }

    if (safe < 1) {
      return Math.round(safe * 1000) + 'ms';
    }

    if (safe < 60) {
      const precision = safe < 10 ? 2 : 1;
      return safe.toFixed(precision).replace(/\.0+$/, '').replace(/(\.\d*[1-9])0+$/, '$1') + 's';
    }

    const wholeSeconds = Math.floor(safe);
    const minutes = Math.floor(wholeSeconds / 60);
    const remain = wholeSeconds % 60;
    if (remain === 0) {
      return minutes + 'm';
    }
    return minutes + 'm ' + remain + 's';
  }

  function formatSecondsForField(seconds) {
    const safe = snapTimelineSeconds(seconds);
    if (safe <= 0) {
      return '0s';
    }

    if (safe < 1) {
      const ms = Math.round(safe * 1000);
      return ms + 'ms';
    }

    return safe.toFixed(3).replace(/\.0+$/, '').replace(/(\.\d*[1-9])0+$/, '$1') + 's';
  }

  function formatTimelineClock(seconds) {
    const safe = clamp(Number(seconds) || 0, 0, TIMELINE_MAX_SECONDS);
    const totalFrames = Math.round(safe * TIMELINE_FPS);
    const mins = Math.floor(totalFrames / (TIMELINE_FPS * 60));
    const secs = Math.floor(totalFrames / TIMELINE_FPS) % 60;
    const frames = totalFrames % TIMELINE_FPS;
    return mins + ':' + String(secs).padStart(2, '0') + ':' + String(frames).padStart(2, '0');
  }

  function getLayerTiming($row) {
    const startSeconds = clamp(parseDurationToSeconds(getField($row, 'start').val()), 0, TIMELINE_MAX_SECONDS);
    const durationSeconds = clamp(parseDurationToSeconds(getField($row, 'duration').val()), 0, TIMELINE_MAX_SECONDS);
    const endSeconds = clamp(startSeconds + durationSeconds, startSeconds, TIMELINE_MAX_SECONDS);

    return {
      start: startSeconds,
      duration: durationSeconds,
      end: endSeconds,
    };
  }

  function setLayerTiming($row, startSeconds, endSeconds) {
    if (!$row || !$row.length) {
      return;
    }

    const safeStart = snapTimelineSeconds(startSeconds);
    const safeEndRaw = clamp(Number(endSeconds) || safeStart, safeStart, TIMELINE_MAX_SECONDS);
    let safeEnd = snapTimelineSeconds(safeEndRaw);
    if (safeEnd > safeStart && safeEnd - safeStart < TIMELINE_MIN_DURATION_SECONDS) {
      safeEnd = snapTimelineSeconds(safeStart + TIMELINE_MIN_DURATION_SECONDS);
    }
    const safeDuration = Math.max(0, safeEnd - safeStart);

    getField($row, 'start').val(formatSecondsForField(safeStart));
    getField($row, 'duration').val(formatSecondsForField(safeDuration));
  }

  function getTimelinePlayheadLeftPx() {
    return TIMELINE_LABEL_WIDTH + TIMELINE_ROW_GAP + (timelinePlayheadSeconds * TIMELINE_PIXELS_PER_SECOND);
  }

  function updateTimelineControlsState() {
    const $play = $timeline.find('.cavinx-auth-timeline-play');
    const $time = $timeline.find('.cavinx-auth-timeline-time');
    if ($play.length) {
      $play.toggleClass('is-playing', timelinePlaying);
      $play.attr('aria-pressed', timelinePlaying ? 'true' : 'false');
      $play.text(timelinePlaying ? 'Pause' : 'Play');
    }
    if ($time.length) {
      $time.text(formatTimelineClock(timelinePlayheadSeconds));
    }
  }

  function updateTimelinePlayheadUi(options) {
    const opts = options || {};
    const $playhead = $timeline.find('.cavinx-auth-timeline-playhead');
    const playheadLeft = getTimelinePlayheadLeftPx();

    if ($playhead.length) {
      $playhead.css('left', playheadLeft + 'px');
    }

    $timeline.find('.cavinx-auth-timeline-bar').each(function () {
      const $bar = $(this);
      const start = parseFloat(($bar.attr('data-start-seconds') || '0').toString());
      const end = parseFloat(($bar.attr('data-end-seconds') || '0').toString());
      if (!Number.isFinite(start) || !Number.isFinite(end)) {
        $bar.removeClass('is-active');
        return;
      }
      const active = timelinePlayheadSeconds >= start && timelinePlayheadSeconds <= end;
      $bar.toggleClass('is-active', active);
    });

    if (opts.ensureVisible) {
      const $scroll = $timeline.find('.cavinx-auth-timeline-scroll');
      if ($scroll.length) {
        const visibleLeft = $scroll.scrollLeft();
        const visibleRight = visibleLeft + $scroll.innerWidth();
        if (playheadLeft < visibleLeft + 40 || playheadLeft > visibleRight - 40) {
          $scroll.scrollLeft(Math.max(0, playheadLeft - ($scroll.innerWidth() * 0.5)));
        }
      }
    }

    updateTimelineControlsState();
  }

  function setTimelinePlayhead(seconds, options) {
    const opts = options || {};
    timelinePlayheadSeconds = clamp(Number(seconds) || 0, 0, TIMELINE_MAX_SECONDS);
    updateTimelinePlayheadUi({ ensureVisible: !!opts.ensureVisible });
  }

  function stopTimelinePlayback() {
    timelinePlaying = false;
    timelineLastTickMs = 0;
    if (timelinePlaybackRaf) {
      cancelAnimationFrame(timelinePlaybackRaf);
      timelinePlaybackRaf = 0;
    }
    updateTimelineControlsState();
  }

  function tickTimelinePlayback(nowMs) {
    if (!timelinePlaying) {
      return;
    }

    const now = Number(nowMs) || performance.now();
    if (!timelineLastTickMs) {
      timelineLastTickMs = now;
    }

    const deltaSeconds = Math.max(0, (now - timelineLastTickMs) / 1000);
    timelineLastTickMs = now;

    let next = timelinePlayheadSeconds + deltaSeconds;
    if (next > TIMELINE_MAX_SECONDS) {
      next = 0;
    }

    timelinePlayheadSeconds = next;
    updateTimelinePlayheadUi({ ensureVisible: true });
    timelinePlaybackRaf = requestAnimationFrame(tickTimelinePlayback);
  }

  function startTimelinePlayback() {
    if (timelinePlaying) {
      return;
    }
    timelinePlaying = true;
    timelineLastTickMs = 0;
    updateTimelineControlsState();
    timelinePlaybackRaf = requestAnimationFrame(tickTimelinePlayback);
  }

  function getSecondsFromTimelinePointer(event, $relativeTo) {
    if (!$relativeTo || !$relativeTo.length) {
      return 0;
    }

    // During live rerender (drag), the previous track node may be detached.
    // Resolve a fresh timeline node to keep cursor/handle alignment stable.
    let $target = $relativeTo;
    const node = $target[0];
    if (node && typeof node.getBoundingClientRect === 'function' && !document.body.contains(node)) {
      const layerId = ($target.attr('data-layer-id') || '').toString();
      if (layerId) {
        const $liveTrack = $timeline.find('.cavinx-auth-timeline-track[data-layer-id="' + layerId + '"]').first();
        if ($liveTrack.length) {
          $target = $liveTrack;
        }
      } else {
        const $liveRuler = $timeline.find('.cavinx-auth-timeline-ruler-track').first();
        if ($liveRuler.length) {
          $target = $liveRuler;
        }
      }
    }

    const rect = $target[0].getBoundingClientRect();
    const width = Math.max(1, rect.width || timelineWidthPxGlobal);
    const left = clamp(event.clientX - rect.left, 0, width);
    const seconds = (left / width) * TIMELINE_MAX_SECONDS;
    return snapTimelineSeconds(seconds);
  }

  function isPrimaryPointerEvent(event) {
    const nativeEvent = event && event.originalEvent ? event.originalEvent : event;
    if (!nativeEvent) {
      return true;
    }

    if (typeof nativeEvent.isPrimary === 'boolean' && !nativeEvent.isPrimary) {
      return false;
    }

    if (typeof nativeEvent.button === 'number' && nativeEvent.button !== 0) {
      return false;
    }

    if (typeof nativeEvent.which === 'number' && nativeEvent.which !== 0 && nativeEvent.which !== 1) {
      return false;
    }

    return true;
  }

  function isPrimaryPointerStreamEvent(event) {
    const nativeEvent = event && event.originalEvent ? event.originalEvent : event;
    if (!nativeEvent) {
      return true;
    }
    if (typeof nativeEvent.isPrimary === 'boolean' && !nativeEvent.isPrimary) {
      return false;
    }
    return true;
  }

  let timelineWidthPxGlobal = Math.max(900, TIMELINE_MAX_SECONDS * TIMELINE_PIXELS_PER_SECOND);

  function appendTimelineRuler($container, timelineWidthPx) {
    const $ruler = $('<div class="cavinx-auth-timeline-ruler" aria-hidden="true"></div>');
    const $rulerRow = $('<div class="cavinx-auth-timeline-ruler-row"></div>');
    const $spacer = $('<div class="cavinx-auth-timeline-ruler-spacer"></div>');
    const $rulerMain = $('<div class="cavinx-auth-timeline-ruler-main"></div>');
    const $track = $('<div class="cavinx-auth-timeline-ruler-track"></div>');
    const $labels = $('<div class="cavinx-auth-timeline-ruler-labels"></div>');
    $rulerMain.css('width', timelineWidthPx + 'px');

    function pushTick(seconds, label, classes) {
      const left = clamp(seconds * TIMELINE_PIXELS_PER_SECOND, 0, timelineWidthPx);
      const className = classes ? ' ' + classes : '';
      const $tick = $('<span class="cavinx-auth-timeline-ruler-tick' + className + '"></span>');
      let labelClass = 'cavinx-auth-timeline-ruler-label' + className;

      if (seconds === 0) {
        labelClass += ' is-origin';
      } else if (seconds >= TIMELINE_MAX_SECONDS) {
        labelClass += ' is-end';
      }

      const $tickLabel = $('<span class="' + labelClass + '"></span>');

      $tick.css('left', left + 'px');
      $track.append($tick);

      if (label) {
        $tickLabel.css('left', left + 'px').text(label);
        $labels.append($tickLabel);
      }
    }

    const halfStep = 0.5;
    const maxHalfSteps = Math.round(TIMELINE_MAX_SECONDS / halfStep);
    for (let step = 0; step <= maxHalfSteps; step += 1) {
      const second = step * halfStep;
      if (second === 0) {
        pushTick(second, '0s', 'is-major');
        continue;
      }

      if (Number.isInteger(second) && second % 60 === 0) {
        pushTick(second, Math.round(second / 60) + 'm', 'is-major');
        continue;
      }

      if (Number.isInteger(second)) {
        const wholeSecond = Math.round(second);
        const label = wholeSecond % 5 === 0 ? formatTimelineSecondLabel(wholeSecond) : '';
        pushTick(second, label, 'is-second');
        continue;
      }

      pushTick(second, '', 'is-tiny');
    }

    $rulerMain.append($track, $labels);
    $rulerRow.append($spacer, $rulerMain);
    $ruler.append($rulerRow);
    $container.append($ruler);
  }

  function normalizeImageInput(rawValue) {
    const value = String(rawValue || '').trim();
    if (!value) {
      return '';
    }

    if (/^https?:\/\//i.test(value) || /^\/\//.test(value)) {
      return value;
    }

    if (/^\d+$/.test(value)) {
      return '';
    }

    if (/^\/wp-content\/uploads\//.test(value) || /^wp-content\/uploads\//.test(value)) {
      if (!homeUrl) return value.replace(/^\//, '');
      return homeUrl + '/' + value.replace(/^\//, '');
    }

    if (/^\/uploads\//.test(value) || /^uploads\//.test(value)) {
      if (!homeUrl) return value.replace(/^\//, '');
      return homeUrl + '/wp-content/' + value.replace(/^\//, '');
    }

    if (value.startsWith('/')) {
      if (!homeUrl) return value;
      return homeUrl + value;
    }

    if (uploadsBaseUrl) {
      return uploadsBaseUrl + '/' + value.replace(/^\//, '');
    }

    return value;
  }

  function compactImageValue(url) {
    const value = String(url || '').trim();
    if (!value) {
      return '';
    }

    if (uploadsBaseUrl && value.startsWith(uploadsBaseUrl + '/')) {
      return value.slice((uploadsBaseUrl + '/').length);
    }

    return value;
  }

  function getField($row, key) {
    return $row.find('[name$="[' + key + ']"]').first();
  }

  function getLayerId($row) {
    const $idField = getField($row, 'id');
    let idValue = ($idField.val() || '').toString().trim();
    if (!idValue) {
      idValue = makeLayerId();
      $idField.val(idValue);
    }
    return idValue;
  }

  function getRows() {
    return $tbody.find('tr.cavinx-layer-row');
  }

  function getRowById(layerId) {
    return getRows().filter(function () {
      return getLayerId($(this)) === layerId;
    }).first();
  }

  function getSelectedRow() {
    if (!selectedLayerId) {
      return $();
    }
    return getRowById(selectedLayerId);
  }

  function updateRowState($row) {
    const locked = $row.find('.cavinx-auth-layer-locked').is(':checked');
    const hidden = $row.find('.cavinx-auth-layer-hidden').is(':checked');

    $row.toggleClass('is-locked', locked);
    $row.toggleClass('is-hidden', hidden);

    $row.find('.cavinx-lockable, .cavinx-auth-layer-up, .cavinx-auth-layer-down, .cavinx-auth-layer-delete').prop('disabled', locked);
  }

  function getInlineRenameInput(layerId) {
    const safeLayerId = (layerId || '').toString();
    if (!safeLayerId) {
      return $('.cavinx-auth-layer-rename-input, .cavinx-auth-timeline-rename-input').first();
    }

    const selectorList = '.cavinx-auth-layer-list-item[data-layer-id="' + safeLayerId + '"] .cavinx-auth-layer-rename-input';
    const selectorTimeline = '.cavinx-auth-timeline-label[data-layer-id="' + safeLayerId + '"] .cavinx-auth-timeline-rename-input';
    return $layerList.find(selectorList).add($timeline.find(selectorTimeline)).first();
  }

  function startInlineLayerRename(layerId, target) {
    const safeLayerId = (layerId || '').toString();
    const safeTarget = target === 'timeline' ? 'timeline' : 'list';
    if (!safeLayerId) {
      return;
    }

    if (inlineRenameLayerId === safeLayerId) {
      const $currentInput = getInlineRenameInput(safeLayerId);
      if ($currentInput.length) {
        $currentInput.trigger('focus').trigger('select');
        if (inlineRenameTarget === safeTarget) {
          return;
        }
      }
      if (inlineRenameTarget !== safeTarget) {
        finishInlineLayerRename(true);
      }
    }

    const $row = getRowById(safeLayerId);
    if (!$row.length || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    if (inlineRenameLayerId && inlineRenameLayerId !== safeLayerId) {
      finishInlineLayerRename(true);
    }

    if (selectedLayerId !== safeLayerId) {
      setRowSelected($row);
    }

    const $listButton = $layerList.find('.cavinx-auth-layer-list-item[data-layer-id="' + safeLayerId + '"]').first();
    const $timelineButton = $timeline.find('.cavinx-auth-timeline-label[data-layer-id="' + safeLayerId + '"]').first();
    const $nameHost = safeTarget === 'timeline'
      ? $timelineButton.find('.cavinx-auth-timeline-layer-name').first()
      : $listButton.find('.cavinx-auth-layer-list-name').first();
    if (!$nameHost.length) {
      return;
    }

    const currentName = ($nameHost.text() || getField($row, 'name').val() || 'Layer').toString().trim() || 'Layer';
    const inputClass = safeTarget === 'timeline'
      ? 'cavinx-auth-timeline-rename-input'
      : 'cavinx-auth-layer-rename-input';
    const $input = $('<input type="text" class="' + inputClass + '" maxlength="120" autocomplete="off">');
    $input.val(currentName);

    inlineRenameLayerId = safeLayerId;
    inlineRenameTarget = safeTarget;
    if ($listButton.length) {
      $listButton.toggleClass('is-renaming', safeTarget === 'list');
    }
    if ($timelineButton.length) {
      $timelineButton.toggleClass('is-renaming', safeTarget === 'timeline');
    }
    $nameHost.empty().append($input);

    window.setTimeout(function () {
      $input.trigger('focus').trigger('select');
    }, 10);
  }

  function finishInlineLayerRename(commit) {
    const layerId = (inlineRenameLayerId || '').toString();
    if (!layerId) {
      return;
    }

    const $input = getInlineRenameInput(layerId);
    if (!$input.length) {
      inlineRenameLayerId = '';
      inlineRenameTarget = 'list';
      renderLayerList();
      renderTimeline();
      return;
    }

    const rawValue = ($input.val() || '').toString();
    const nextName = rawValue.trim() || 'Layer';
    inlineRenameLayerId = '';
    inlineRenameTarget = 'list';

    if (!commit) {
      renderLayerList();
      renderTimeline();
      return;
    }

    const $row = getRowById(layerId);
    if (!$row.length || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
      renderLayerList();
      renderTimeline();
      return;
    }

    const prevName = (getField($row, 'name').val() || 'Layer').toString().trim() || 'Layer';
    if (prevName === nextName) {
      renderLayerList();
      renderTimeline();
      return;
    }

    getField($row, 'name').val(nextName);
    updateRowState($row);
    renderPreview();
    setRowSelected($row);
  }

  function renumberRows() {
    getRows().each(function (index) {
      const $row = $(this);
      $row.attr('data-index', index);
      $row.find('.cavinx-layer-order').text(index + 1);

      $row.find(':input[name]').each(function () {
        const $input = $(this);
        const name = $input.attr('name') || '';
        const nextName = name.replace(/layers\[(?:\d+|__index__)\]/, 'layers[' + index + ']');
        $input.attr('name', nextName);
      });
    });
  }

  function getDesktopSceneSize() {
    let w = parseInt(($stageWidth.val() || '1240').toString(), 10);
    let h = parseInt(($stageHeight.val() || '768').toString(), 10);

    if (!Number.isFinite(w)) w = 1240;
    if (!Number.isFinite(h)) h = 768;

    w = clamp(w, 320, 5000);
    h = clamp(h, 240, 3000);

    return { w, h };
  }

  function getPresetsForDevice(device) {
    return devicePresets[device] || [];
  }

  function getPresetById(device, presetId) {
    return getPresetsForDevice(device).find(function (preset) {
      return preset.id === presetId;
    }) || null;
  }

  function getCurrentPreset(device) {
    const presetId = (currentPresetByDevice[device] || '').toString();
    const preset = getPresetById(device, presetId);
    if (preset) {
      return preset;
    }

    const firstPreset = getPresetsForDevice(device)[0] || null;
    if (firstPreset) {
      currentPresetByDevice[device] = firstPreset.id;
    }
    return firstPreset;
  }

  function refreshPresetControl() {
    if (!$sizePreset.length) {
      return;
    }

    const presets = getPresetsForDevice(currentDevice);
    const currentPreset = getCurrentPreset(currentDevice);
    const selectedId = currentPreset ? currentPreset.id : '';

    $sizePreset.empty();

    presets.forEach(function (preset) {
      const $option = $('<option></option>');
      $option.val(preset.id).text(preset.label);
      if (preset.id === selectedId) {
        $option.prop('selected', true);
      }
      $sizePreset.append($option);
    });
  }

  function syncDesktopPresetFromInputs() {
    const size = getDesktopSceneSize();
    const matchedPreset = getPresetsForDevice('desktop').find(function (preset) {
      return !preset.custom && preset.w === size.w && preset.h === size.h;
    });

    currentPresetByDevice.desktop = matchedPreset ? matchedPreset.id : 'desktop_custom';
  }

  function getActiveSceneSize() {
    const desktop = getDesktopSceneSize();
    if (currentDevice === 'desktop') {
      return desktop;
    }

    const preset = getCurrentPreset(currentDevice) || { w: 390, h: 844 };

    if (currentOrientation === 'landscape') {
      return { w: preset.h, h: preset.w };
    }

    return preset;
  }

  function getStageCanvasWidth(sceneSize) {
    if (!$stage.length) {
      return sceneSize.w;
    }

    const $wrap = $stage.closest('.cavinx-auth-layers-stage-wrap');
    const wrapWidth = $wrap.innerWidth() || 1200;
    const wrapHeight = $wrap.innerHeight() || 720;
    const maxHeight = Math.max(220, wrapHeight - 12);
    let widthByHeight = (sceneSize.w / sceneSize.h) * maxHeight;

    if (!Number.isFinite(widthByHeight) || widthByHeight <= 0) {
      widthByHeight = wrapWidth;
    }

    let canvasWidth = Math.min(wrapWidth, widthByHeight);
    if (currentDevice === 'tablet') {
      canvasWidth = Math.min(canvasWidth, 900);
    } else if (currentDevice === 'mobile') {
      canvasWidth = Math.min(canvasWidth, 480);
    }

    return clamp(Math.round(canvasWidth), 260, wrapWidth);
  }

  function getStageWorkspaceSize(sceneSize) {
    const width = Math.max(
      Math.round(Number(sceneSize && sceneSize.w) || 0),
      STAGE_WORKSPACE_MIN_UNITS
    );
    const height = Math.max(
      Math.round(Number(sceneSize && sceneSize.h) || 0),
      STAGE_WORKSPACE_MIN_UNITS
    );

    return { w: width, h: height };
  }

  function syncStageViewportScale(sceneSize) {
    if (!$stage.length || !$stageRulerFrame.length || !$stageRulerViewport.length) {
      return;
    }

    const rulerRaw = window.getComputedStyle($stageRulerFrame[0]).getPropertyValue('--cavinx-stage-ruler-size');
    let rulerSize = parseFloat(rulerRaw);

    if (!Number.isFinite(rulerSize) || rulerSize <= 0) {
      rulerSize = 28;
    }

    const zoomFactor = clamp(stageZoomPercent, STAGE_ZOOM_MIN_PERCENT, STAGE_ZOOM_MAX_PERCENT) / 100;
    const scale = clamp(zoomFactor, 0.05, 4);
    stageRenderScale = scale;
    const workspaceSize = getStageWorkspaceSize(sceneSize);

    const scaledWorkspaceWidth = Math.max(1, Math.round(workspaceSize.w * scale));
    const scaledWorkspaceHeight = Math.max(1, Math.round(workspaceSize.h * scale));
    const viewportWidth = Math.max(1, Math.floor(rulerSize + scaledWorkspaceWidth));
    const viewportHeight = Math.max(1, Math.floor(rulerSize + scaledWorkspaceHeight));

    $stageRulerViewport.css({
      width: viewportWidth + 'px',
      height: viewportHeight + 'px',
    });

    if ($stageCanvasWrap.length) {
      $stageCanvasWrap.css({
        width: scaledWorkspaceWidth + 'px',
        height: scaledWorkspaceHeight + 'px',
      });
    }

    $stageRulerFrame.css({
      width: viewportWidth + 'px',
      height: viewportHeight + 'px',
      transform: 'none',
    });

    $stage.css({
      transform: 'scale(' + scale + ')',
      transformOrigin: 'top left',
    });
  }

  function updateDeviceControls() {
    const isDesktop = currentDevice === 'desktop';

    $deviceButtons.each(function () {
      const $button = $(this);
      const isActive = ($button.data('device') || '').toString() === currentDevice;
      $button.toggleClass('is-active', isActive);
      $button.attr('aria-pressed', isActive ? 'true' : 'false');
    });

    $stageWidth.prop('disabled', !isDesktop);
    $stageHeight.prop('disabled', !isDesktop);
    refreshPresetControl();

    if ($orientationButton.length) {
      const $label = $orientationButton.find('.cavinx-auth-btn-label').first();
      $orientationButton.prop('disabled', isDesktop);
      if ($label.length) {
        $label.text(currentOrientation === 'landscape' ? 'Landscape' : 'Portrait');
      } else {
        $orientationButton.text(currentOrientation === 'landscape' ? 'Landscape' : 'Portrait');
      }
      $orientationButton.attr('data-orientation', currentOrientation);
      $orientationButton.toggleClass('is-disabled', isDesktop);
    }
  }

  function isFullscreenActive() {
    return !!pluginViewFullscreen;
  }

  function getFullscreenElement() {
    return (
      document.fullscreenElement ||
      document.webkitFullscreenElement ||
      document.mozFullScreenElement ||
      document.msFullscreenElement ||
      null
    );
  }

  function isBrowserFullscreenActive() {
    return !!getFullscreenElement();
  }

  function updateFullscreenButton() {
    if (!$fullscreenButton.length) {
      return;
    }

    const enterLabel = ($fullscreenButton.attr('data-label-enter') || 'Full Screen').toString();
    const exitLabel = ($fullscreenButton.attr('data-label-exit') || 'Exit Full Screen').toString();
    const enterIcon = ($fullscreenButton.attr('data-icon-enter') || 'dashicons-editor-expand').toString();
    const exitIcon = ($fullscreenButton.attr('data-icon-exit') || 'dashicons-editor-contract').toString();
    const active = isFullscreenActive();
    const $icon = $fullscreenButton.find('.cavinx-auth-btn-icon').first();
    const $label = $fullscreenButton.find('.cavinx-auth-btn-label').first();

    if ($label.length) {
      $label.text(active ? exitLabel : enterLabel);
    } else {
      $fullscreenButton.text(active ? exitLabel : enterLabel);
    }

    if ($icon.length) {
      if (enterIcon) {
        $icon.removeClass(enterIcon);
      }
      if (exitIcon) {
        $icon.removeClass(exitIcon);
      }
      $icon.addClass(active ? exitIcon : enterIcon);
    }

    $fullscreenButton.toggleClass('is-active', active).attr('aria-pressed', active ? 'true' : 'false');
  }

  function updateBrowserFullscreenButton() {
    if (!$browserFullscreenButton.length) {
      return;
    }

    const enterLabel = ($browserFullscreenButton.attr('data-label-enter') || 'Full Screen').toString();
    const exitLabel = ($browserFullscreenButton.attr('data-label-exit') || 'Exit Full Screen').toString();
    const enterIcon = ($browserFullscreenButton.attr('data-icon-enter') || 'dashicons-fullscreen-alt').toString();
    const exitIcon = ($browserFullscreenButton.attr('data-icon-exit') || 'dashicons-fullscreen-exit-alt').toString();
    const active = isBrowserFullscreenActive();
    const $icon = $browserFullscreenButton.find('.cavinx-auth-btn-icon').first();
    const $label = $browserFullscreenButton.find('.cavinx-auth-btn-label').first();

    if ($label.length) {
      $label.text(active ? exitLabel : enterLabel);
    } else {
      $browserFullscreenButton.text(active ? exitLabel : enterLabel);
    }

    if ($icon.length) {
      if (enterIcon) {
        $icon.removeClass(enterIcon);
      }
      if (exitIcon) {
        $icon.removeClass(exitIcon);
      }
      $icon.addClass(active ? exitIcon : enterIcon);
    }

    $browserFullscreenButton.toggleClass('is-active', active).attr('aria-pressed', active ? 'true' : 'false');
  }

  function requestBrowserFullscreen(target) {
    const element = target && target.nodeType === 1 ? target : document.documentElement;
    if (element.requestFullscreen) {
      return element.requestFullscreen();
    }
    if (element.webkitRequestFullscreen) {
      return element.webkitRequestFullscreen();
    }
    if (element.mozRequestFullScreen) {
      return element.mozRequestFullScreen();
    }
    if (element.msRequestFullscreen) {
      return element.msRequestFullscreen();
    }
    return null;
  }

  function exitBrowserFullscreen() {
    if (document.exitFullscreen) {
      return document.exitFullscreen();
    }
    if (document.webkitExitFullscreen) {
      return document.webkitExitFullscreen();
    }
    if (document.mozCancelFullScreen) {
      return document.mozCancelFullScreen();
    }
    if (document.msExitFullscreen) {
      return document.msExitFullscreen();
    }
    return null;
  }

  function syncBrowserFullscreenLayoutState() {
    const active = isBrowserFullscreenActive();
    updateBrowserFullscreenButton();

    if (!active && browserFullscreenAutoLargeRestore !== null) {
      setPluginViewerFullscreen(!!browserFullscreenAutoLargeRestore, { skipRender: true, forceRender: false });
      browserFullscreenAutoLargeRestore = null;
    }

    triggerEditorResizeSync();
    renderPreview();
  }

  function toggleBrowserFullscreenMode() {
    if (isBrowserFullscreenActive()) {
      exitBrowserFullscreen();
      return;
    }

    browserFullscreenAutoLargeRestore = isFullscreenActive();
    if (!isFullscreenActive()) {
      setPluginViewerFullscreen(true, { skipRender: true, forceRender: false });
    }

    const target = $builderShell.length ? $builderShell[0] : document.documentElement;
    requestBrowserFullscreen(target);
    window.setTimeout(function () {
      syncBrowserFullscreenLayoutState();
    }, 120);
  }

  function setPluginViewerFullscreen(active, options) {
    const opts = options || {};
    const nextState = !!active;
    const stateChanged = pluginViewFullscreen !== nextState;

    pluginViewFullscreen = nextState;

    if ($builderShell.length) {
      $builderShell.toggleClass('is-plugin-view-full', pluginViewFullscreen);
    }

    if (document.body) {
      document.body.classList.toggle('cavinx-auth-plugin-view-full', pluginViewFullscreen);
    }

    updateFullscreenButton();
    updateBrowserFullscreenButton();
    updateAdminChromeOffsets();

    if (!opts.skipRender && (stateChanged || opts.forceRender)) {
      renderPreview();
    }
  }

  function resetToWindowedStart(options) {
    setPluginViewerFullscreen(false, options);
  }

  function toggleFullscreenMode() {
    setPluginViewerFullscreen(!isFullscreenActive());
  }

  function updateStageSize() {
    const desktop = getDesktopSceneSize();
    if (currentDevice === 'desktop') {
      $stageWidth.val(desktop.w);
      $stageHeight.val(desktop.h);
    }

    const sceneSize = getActiveSceneSize();
    const activePreset = getCurrentPreset(currentDevice);
    const sceneLabel = currentDevice === 'desktop'
      ? 'Web'
      : (currentDevice === 'tablet' ? 'Tablet' : 'Mobile');

    if ($stage.length) {
      $stage.css({
        width: sceneSize.w + 'px',
        height: sceneSize.h + 'px',
      });
      $stage.attr('data-device', currentDevice);
      $stage.attr('data-orientation', currentOrientation);
    }

    syncStageViewportScale(sceneSize);

    if ($stageSizeLabel.length) {
      let text = sceneSize.w + 'x' + sceneSize.h + ' · ' + sceneLabel;
      if (activePreset && activePreset.label) {
        text += ' · ' + activePreset.label;
      }
      if (currentDevice !== 'desktop') {
        text += ' ' + currentOrientation;
      }
      text += ' · ' + String(Math.round(stageZoomPercent)) + '%';
      $stageSizeLabel.text(text);
    }
  }

  function setRowSelected($row) {
    getRows().removeClass('is-selected');
    $stage.find('.cavinx-auth-preview-layer').removeClass('is-selected');

    if (!$row || !$row.length) {
      selectedLayerId = '';
      refreshInspector();
      renderLayerList();
      syncQuickToolAvailability();
      applyTimelineSelectionAccent();
      return;
    }

    selectedLayerId = getLayerId($row);
    $row.addClass('is-selected');
    $stage.find('.cavinx-auth-preview-layer[data-layer-id="' + selectedLayerId + '"]').addClass('is-selected');

    refreshInspector();
    renderLayerList();
    syncQuickToolAvailability();
    applyTimelineSelectionAccent();
  }

  function buildRowFromSource($sourceRow, forcedType) {
    const index = getRows().length;
    const html = rowTemplate.replace(/__index__/g, String(index));
    const $row = $(html);

    if ($sourceRow && $sourceRow.length) {
      ['name', 'type', 'image', 'x', 'y', 'w', 'z', 'opacity', 'range', 'start', 'duration', 'accent', 'anim_effect', 'anim_direction', 'anim_speed', 'anim_easing', 'anim_delay', 'anim_duration'].forEach(function (key) {
        getField($row, key).val(getField($sourceRow, key).val());
      });

      ['float', 'hidden', 'locked', 'accent_enabled'].forEach(function (key) {
        const checked = getField($sourceRow, key).is(':checked');
        getField($row, key).prop('checked', checked);
      });
    }
    getField($row, 'type').val(
      normalizeLayerType(
        forcedType || getField($row, 'type').val(),
        DEFAULT_LAYER_TYPE
      )
    );

    getField($row, 'id').val(makeLayerId());

    $tbody.append($row);
    updateRowState($row);
    renumberRows();
    renderPreview();
    setRowSelected($row);
  }

  function addRow(layerType) {
    buildRowFromSource(null, normalizeLayerType(layerType, DEFAULT_LAYER_TYPE));
  }

  function duplicateSelectedRow() {
    const $selected = getSelectedRow();
    if (!$selected.length) {
      return;
    }

    buildRowFromSource($selected);
  }

  function deleteSelectedRow() {
    const $selected = getSelectedRow();
    if (!$selected.length) {
      return;
    }

    if ($selected.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    const $fallback = $selected.prev('tr.cavinx-layer-row').length
      ? $selected.prev('tr.cavinx-layer-row')
      : $selected.next('tr.cavinx-layer-row');

    $selected.remove();
    renumberRows();
    renderPreview();
    setRowSelected($fallback.length ? $fallback : getRows().first());
  }

  function moveSelected(direction) {
    const $selected = getSelectedRow();
    if (!$selected.length) {
      return;
    }

    if ($selected.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    if (direction === 'up') {
      const $prev = $selected.prev('tr.cavinx-layer-row');
      if ($prev.length) {
        $selected.insertBefore($prev);
      }
    } else {
      const $next = $selected.next('tr.cavinx-layer-row');
      if ($next.length) {
        $selected.insertAfter($next);
      }
    }

    renumberRows();
    renderPreview();
    setRowSelected($selected);
  }

  function renderLayerList() {
    if (!$layerList.length) {
      return;
    }

    $layerList.empty();

    const $rows = getRows();
    if (!$rows.length) {
      $layerList.append('<li class="is-empty">No layers yet</li>');
      return;
    }

    $rows.each(function (index) {
      const $row = $(this);
      const layerId = getLayerId($row);
      const name = (getField($row, 'name').val() || 'Layer').toString();
      const isHidden = $row.find('.cavinx-auth-layer-hidden').is(':checked');
      const isLocked = $row.find('.cavinx-auth-layer-locked').is(':checked');

      const $item = $('<li></li>');
      const $button = $('<button type="button" class="cavinx-auth-layer-list-item"></button>');
      $button.attr('data-layer-id', layerId);
      $button.append('<span class="cavinx-auth-layer-list-order">' + String(index + 1) + '</span>');
      $button.append('<span class="cavinx-auth-layer-list-name"></span>');
      $button.find('.cavinx-auth-layer-list-name').text(name);

      const badges = [];
      if (isLocked) badges.push('<span class="badge is-lock dashicons dashicons-lock" aria-hidden="true"></span>');
      if (isHidden) badges.push('<span class="badge is-hide dashicons dashicons-hidden" aria-hidden="true"></span>');
      if (badges.length) {
        $button.append('<span class="cavinx-auth-layer-list-badges">' + badges.join('') + '</span>');
      }

      if (selectedLayerId === layerId) {
        $button.addClass('is-active');
      }

      $item.append($button);
      $layerList.append($item);
    });
  }

  function renderTimeline() {
    if (!$timeline.length) {
      return;
    }

    $timeline.empty();
    const $rows = getRows();
    if (openTimelineAccentLayerId) {
      const hasOpenPaletteLayer = $rows.filter(function () {
        return getLayerId($(this)) === openTimelineAccentLayerId;
      }).length > 0;
      if (!hasOpenPaletteLayer) {
        openTimelineAccentLayerId = '';
      }
    }
    timelineWidthPxGlobal = Math.max(900, TIMELINE_MAX_SECONDS * TIMELINE_PIXELS_PER_SECOND);
    $timeline.css('--cavinx-track-width', timelineWidthPxGlobal + 'px');
    $timeline.css('--cavinx-label-width', TIMELINE_LABEL_WIDTH + 'px');
    $timeline.css('--cavinx-row-gap', TIMELINE_ROW_GAP + 'px');

    const $head = $('<div class="cavinx-auth-timeline-head"></div>');
    $head.append('<span class="cavinx-auth-timeline-head-title">Timeline</span>');
    $head.append(
      '<span class="cavinx-auth-timeline-head-icons" aria-hidden="true">' +
        '<span class="cavinx-auth-timeline-head-icon is-lock"></span>' +
        '<span class="cavinx-auth-timeline-head-icon is-view"></span>' +
        '<span class="cavinx-auth-timeline-head-icon is-accent"></span>' +
      '</span>'
    );

    const $controls = $('<div class="cavinx-auth-timeline-controls"></div>');
    $controls.append('<button type="button" class="button cavinx-auth-timeline-play" aria-pressed="false">Play</button>');
    $controls.append('<button type="button" class="button cavinx-auth-timeline-reset">Reset</button>');
    $controls.append('<span class="cavinx-auth-timeline-time">0:00:00</span>');
    $head.append($controls);
    $timeline.append($head);

    const $scroll = $('<div class="cavinx-auth-timeline-scroll"></div>');
    const $canvas = $('<div class="cavinx-auth-timeline-canvas"></div>');
    $canvas.css('width', (TIMELINE_LABEL_WIDTH + TIMELINE_ROW_GAP + timelineWidthPxGlobal) + 'px');
    appendTimelineRuler($canvas, timelineWidthPxGlobal);

    if (!$rows.length) {
      $canvas.append('<div class="cavinx-auth-timeline-empty">No layers to preview.</div>');
      $canvas.append('<div class="cavinx-auth-timeline-playhead" aria-hidden="true"><span class="cavinx-auth-timeline-playhead-cap"></span></div>');
      $scroll.append($canvas);
      $timeline.append($scroll);
      applyTimelineSelectionAccent();
      stopTimelinePlayback();
      setTimelinePlayhead(0);
      return;
    }

    const $rowsWrap = $('<div class="cavinx-auth-timeline-rows"></div>');

    $rows.each(function (index) {
      const $row = $(this);
      const layerId = getLayerId($row);
      const name = (getField($row, 'name').val() || 'Layer').toString();
      const locked = $row.find('.cavinx-auth-layer-locked').is(':checked');
      const hidden = $row.find('.cavinx-auth-layer-hidden').is(':checked');
      const visible = !hidden;
      const accentState = getLayerAccentState($row);
      const accentRgb = hexToRgb(accentState.accent);
      const timing = getLayerTiming($row);
      const startSeconds = timing.start;
      const durationSeconds = timing.duration;
      const endSeconds = timing.end;
      const leftPx = clamp(startSeconds * TIMELINE_PIXELS_PER_SECOND, 0, timelineWidthPxGlobal);
      let barWidthPx = durationSeconds > 0
        ? Math.max(durationSeconds * TIMELINE_PIXELS_PER_SECOND, 14)
        : 12;
      if (leftPx + barWidthPx > timelineWidthPxGlobal) {
        barWidthPx = Math.max(8, timelineWidthPxGlobal - leftPx);
      }

      const $rowLine = $('<div class="cavinx-auth-timeline-row"></div>');
      const isSelected = selectedLayerId && selectedLayerId === layerId;
      if (isSelected) {
        $rowLine.addClass('is-selected');
      }

      const $label = $('<div class="cavinx-auth-timeline-label" role="button" tabindex="0"></div>');
      $label.attr('data-layer-id', layerId);
      if (accentState.enabled) {
        $label.addClass('has-accent');
      }
      $label.append('<span class="cavinx-auth-timeline-index">' + String(index + 1) + '.</span>');
      const $layerIcon = $('<span class="cavinx-auth-timeline-layer-icon" aria-hidden="true"></span>');
      if (accentState.enabled) {
        $layerIcon.addClass('has-accent').css('--cavinx-layer-accent', accentState.accent);
      }
      $label.append($layerIcon);
      $label.append('<span class="cavinx-auth-timeline-layer-name"></span>');
      $label.find('.cavinx-auth-timeline-layer-name').text(name);

      const $layerControls = $('<span class="cavinx-auth-timeline-layer-controls"></span>');
      const $lockToggle = $('<button type="button" class="cavinx-auth-timeline-layer-toggle is-lock" data-toggle="lock"></button>');
      const $viewToggle = $('<button type="button" class="cavinx-auth-timeline-layer-toggle is-view" data-toggle="view"></button>');
      const $accentToggle = $('<button type="button" class="cavinx-auth-timeline-layer-toggle is-accent" data-toggle="accent"></button>');
      const $accentPicker = $('<input type="color" class="cavinx-auth-timeline-accent-picker" data-toggle="accent-picker">');
      const $accentPalette = $('<div class="cavinx-auth-timeline-accent-palette" data-toggle="accent-palette"></div>');

      $lockToggle.toggleClass('is-on', locked);
      $lockToggle.attr('aria-pressed', locked ? 'true' : 'false');
      $lockToggle.attr('title', locked ? 'Layer locked' : 'Layer unlocked');

      $viewToggle.toggleClass('is-on', visible);
      $viewToggle.attr('aria-pressed', visible ? 'true' : 'false');
      $viewToggle.attr('title', visible ? 'Layer visible' : 'Layer hidden');

      $accentToggle.toggleClass('is-on', accentState.enabled);
      $accentToggle.attr('aria-pressed', accentState.enabled ? 'true' : 'false');
      $accentToggle.attr('title', accentState.enabled ? 'Layer color enabled' : 'Layer color disabled');
      $accentToggle.css('--cavinx-layer-accent', accentState.accent);
      $accentToggle.css('--cavinx-layer-accent-rgb', accentRgb.r + ', ' + accentRgb.g + ', ' + accentRgb.b);

      $accentPicker.attr('aria-label', 'Layer color');
      $accentPicker.attr('data-layer-id', layerId);
      $accentPicker.val(accentState.accent);
      $accentPalette.attr('data-layer-id', layerId);
      $accentPalette.attr('aria-hidden', 'true');

      TIMELINE_ACCENT_SWATCHES.forEach(function (swatchColor) {
        const normalizedSwatch = normalizeHexColor(swatchColor, TIMELINE_DEFAULT_ACCENT);
        const $swatch = $('<button type="button" class="cavinx-auth-timeline-accent-swatch" data-toggle="accent-swatch"></button>');
        $swatch.attr('data-color', normalizedSwatch);
        $swatch.attr('title', normalizedSwatch);
        $swatch.attr('aria-label', 'Set layer color ' + normalizedSwatch);
        $swatch.css('--cavinx-swatch-color', normalizedSwatch);
        if (normalizeHexColor(accentState.accent, TIMELINE_DEFAULT_ACCENT) === normalizedSwatch) {
          $swatch.addClass('is-active');
        }
        $accentPalette.append($swatch);
      });

      if (openTimelineAccentLayerId === layerId) {
        $accentPalette.addClass('is-open');
        $accentPalette.attr('aria-hidden', 'false');
      }

      if (locked) {
        $viewToggle.prop('disabled', true);
        $accentToggle.prop('disabled', true);
      }

      $layerControls.append($lockToggle, $viewToggle, $accentToggle, $accentPicker, $accentPalette);
      $label.append($layerControls);

      const $track = $('<div class="cavinx-auth-timeline-track"></div>');
      $track.css('width', timelineWidthPxGlobal + 'px');
      $track.attr('data-layer-id', layerId);
      const $bar = $('<div class="cavinx-auth-timeline-bar"></div>');
      $bar.attr('data-layer-id', layerId);
      $bar.attr('data-start-seconds', startSeconds.toFixed(3));
      $bar.attr('data-end-seconds', endSeconds.toFixed(3));
      $bar.attr('data-duration-seconds', durationSeconds.toFixed(3));
      $bar.css({ width: barWidthPx + 'px', left: leftPx + 'px' });
      if (hidden) {
        $bar.addClass('is-hidden');
      }
      if (accentState.enabled) {
        $bar.addClass('has-accent');
        $bar.css('--cavinx-layer-accent', accentState.accent);
        $bar.css('--cavinx-layer-accent-rgb', accentRgb.r + ', ' + accentRgb.g + ', ' + accentRgb.b);
      }
      if (durationSeconds <= 0) {
        $bar.addClass('is-static');
      }

      const text = formatTimelineDuration(durationSeconds);
      if (barWidthPx < 72) {
        $bar.addClass('is-compact');
      }
      $bar.attr('title', 'Duration: ' + text);
      $bar.append('<span>' + text + '</span>');
      $bar.append('<button type="button" class="cavinx-auth-timeline-handle is-start" data-handle="start" aria-label="Trim start"></button>');
      $bar.append('<button type="button" class="cavinx-auth-timeline-handle is-end" data-handle="end" aria-label="Trim end"></button>');
      $track.append($bar);

      if (barWidthPx < 72) {
        const $endLabel = $('<span class="cavinx-auth-timeline-end-label"></span>');
        $endLabel.css('left', Math.min(timelineWidthPxGlobal, leftPx + barWidthPx) + 'px').text(text);
        $track.append($endLabel);
      }

      $rowLine.append($label, $track);
      $rowsWrap.append($rowLine);
    });

    $canvas.append($rowsWrap);
    $canvas.append('<div class="cavinx-auth-timeline-playhead" aria-hidden="true"><span class="cavinx-auth-timeline-playhead-cap"></span></div>');
    $scroll.append($canvas);
    $timeline.append($scroll);
    updateTimelineAccentPalettePlacement();
    applyTimelineSelectionAccent();
    updateTimelinePlayheadUi();
  }

  function refreshInspector() {
    if (!$inspectorFields.length) {
      return;
    }

    const $row = getSelectedRow();
    const hasSelection = $row.length > 0;

    $inspectorFields.toggle(hasSelection);
    if ($inspectorEmpty.length) {
      $inspectorEmpty.toggle(!hasSelection);
    }

    if (!hasSelection) {
      updateInspectorLockStateHint();
      updateAnimationBuilderUi();
      return;
    }

    syncingInspector = true;

    inspectorMap.name.val(getField($row, 'name').val());
    inspectorMap.image.val(getField($row, 'image').val());
    inspectorMap.x.val(getField($row, 'x').val());
    inspectorMap.y.val(getField($row, 'y').val());
    inspectorMap.w.val(getField($row, 'w').val());
    inspectorMap.z.val(getField($row, 'z').val());
    inspectorMap.opacity.val(getField($row, 'opacity').val());
    inspectorMap.range.val(getField($row, 'range').val());
    inspectorMap.start.val(getField($row, 'start').val());
    inspectorMap.duration.val(getField($row, 'duration').val());
    inspectorMap.float.prop('checked', getField($row, 'float').is(':checked'));
    inspectorMap.hidden.prop('checked', getField($row, 'hidden').is(':checked'));
    inspectorMap.locked.prop('checked', getField($row, 'locked').is(':checked'));
    inspectorMap.anim_effect.val(normalizeAnimationChoice('effect', getField($row, 'anim_effect').val()));
    inspectorMap.anim_direction.val(normalizeAnimationChoice('direction', getField($row, 'anim_direction').val()));
    inspectorMap.anim_speed.val(normalizeAnimationChoice('speed', getField($row, 'anim_speed').val()));
    inspectorMap.anim_easing.val(normalizeAnimationChoice('easing', getField($row, 'anim_easing').val()));
    inspectorMap.anim_delay.val(normalizeAnimationTime(getField($row, 'anim_delay').val(), ANIMATION_DEFAULTS.delay));
    inspectorMap.anim_duration.val(normalizeAnimationTime(getField($row, 'anim_duration').val(), ANIMATION_DEFAULTS.duration));

    syncingInspector = false;
    updateInspectorLockStateHint();
    updateAnimationBuilderUi();
  }

  function updateInspectorLockStateHint() {
    if (!inspectorMap.locked.length) {
      return;
    }

    const $toggle = inspectorMap.locked.closest('.cavinx-auth-inspector-toggle--locked');
    if (!$toggle.length) {
      return;
    }

    const lockedLabel = ($toggle.attr('data-label-locked') || 'Layer locked').toString();
    const unlockedLabel = ($toggle.attr('data-label-unlocked') || 'Layer unlocked').toString();
    const stateLabel = inspectorMap.locked.is(':checked') ? lockedLabel : unlockedLabel;

    $toggle.attr('data-lock-state', stateLabel);
    inspectorMap.locked.attr('title', stateLabel);
    inspectorMap.locked.attr('aria-label', stateLabel);
  }

  function syncInspectorToRow() {
    if (syncingInspector) {
      return;
    }

    const $row = getSelectedRow();
    if (!$row.length) {
      return;
    }

    getField($row, 'name').val(inspectorMap.name.val());
    getField($row, 'image').val(inspectorMap.image.val());
    getField($row, 'x').val(inspectorMap.x.val());
    getField($row, 'y').val(inspectorMap.y.val());
    getField($row, 'w').val(inspectorMap.w.val());
    getField($row, 'z').val(inspectorMap.z.val());
    getField($row, 'opacity').val(inspectorMap.opacity.val());
    getField($row, 'range').val(inspectorMap.range.val());
    getField($row, 'start').val(inspectorMap.start.val());
    getField($row, 'duration').val(inspectorMap.duration.val());
    getField($row, 'float').prop('checked', inspectorMap.float.is(':checked'));
    getField($row, 'hidden').prop('checked', inspectorMap.hidden.is(':checked'));
    getField($row, 'locked').prop('checked', inspectorMap.locked.is(':checked'));
    getField($row, 'anim_effect').val(normalizeAnimationChoice('effect', inspectorMap.anim_effect.val()));
    getField($row, 'anim_direction').val(normalizeAnimationChoice('direction', inspectorMap.anim_direction.val()));
    getField($row, 'anim_speed').val(normalizeAnimationChoice('speed', inspectorMap.anim_speed.val()));
    getField($row, 'anim_easing').val(normalizeAnimationChoice('easing', inspectorMap.anim_easing.val()));
    getField($row, 'anim_delay').val(normalizeAnimationTime(inspectorMap.anim_delay.val(), ANIMATION_DEFAULTS.delay));
    getField($row, 'anim_duration').val(normalizeAnimationTime(inspectorMap.anim_duration.val(), ANIMATION_DEFAULTS.duration));
    updateInspectorLockStateHint();
    updateAnimationBuilderUi();

    updateRowState($row);
    renderPreview();
  }

  function renderPreview() {
    if (!$stage.length) {
      return;
    }

    updateStageSize();
    renderStageRulers();

    const sceneBgRaw = ($('#cavinx-auth-scene-bg').val() || '').toString().trim();
    const sceneBg = normalizeImageInput(sceneBgRaw);
    const sceneColor = normalizeHexColor(($sceneColorHex.val() || '').toString(), SCENE_DEFAULT_COLOR);
    const sceneColorRgb = hexToRgbWithFallback(sceneColor, SCENE_DEFAULT_COLOR).join(',');
    if (sceneBg) {
      $stage.css('--cavinx-admin-scene-bg', 'url("' + sceneBg.replace(/"/g, '\\"') + '")');
      $stage.addClass('has-scene-bg');
    } else {
      $stage.css('--cavinx-admin-scene-bg', 'none');
      $stage.removeClass('has-scene-bg');
    }
    $stage.css('--cavinx-admin-scene-color', sceneColor);
    $stage.css('--cavinx-admin-scene-color-rgb', sceneColorRgb);

    const stageWidth = $stage.innerWidth() || 1;
    const stageHeight = $stage.innerHeight() || 1;
    $stage.find('.cavinx-auth-preview-layer').remove();

    getRows().each(function () {
      const $row = $(this);
      const layerId = getLayerId($row);
      const layerName = (getField($row, 'name').val() || 'Layer').toString();
      const imageRaw = (getField($row, 'image').val() || '').toString().trim();
      const image = normalizeImageInput(imageRaw);

      const x = parseCssDimensionToPercent(getField($row, 'x').val(), stageWidth, 50);
      const y = parseCssDimensionToPercent(getField($row, 'y').val(), stageHeight, 50);
      const w = parseCssDimensionToPercent(getField($row, 'w').val(), stageWidth, 36);

      const z = parseInt((getField($row, 'z').val() || '2').toString(), 10);
      const opacityValue = parseFloat((getField($row, 'opacity').val() || '1').toString());
      const opacity = Number.isFinite(opacityValue) ? clamp(opacityValue, 0, 1.5) : 1;
      const hidden = $row.find('.cavinx-auth-layer-hidden').is(':checked');
      const locked = $row.find('.cavinx-auth-layer-locked').is(':checked');

      const $layer = $('<div class="cavinx-auth-preview-layer"></div>');
      $layer.attr('data-layer-id', layerId);
      $layer.css({
        left: x + '%',
        top: y + '%',
        width: clamp(w, 5, 95) + '%',
        zIndex: Number.isFinite(z) ? z : 2,
        opacity: opacity,
      });

      if (image) {
        $layer.css('background-image', 'url("' + image.replace(/"/g, '\\"') + '")');
      } else {
        $layer.css('background-image', 'linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03))');
      }

      if (hidden) {
        $layer.addClass('is-hidden');
      }

      if (locked) {
        $layer.addClass('is-locked');
      }

      if (selectedLayerId && selectedLayerId === layerId) {
        $layer.addClass('is-selected');
      }

      $layer.append('<span class="cavinx-auth-preview-layer-label">' + $('<div>').text(layerName).html() + '</span>');
      $stage.append($layer);
    });

    if (!selectedLayerId && getRows().length) {
      setRowSelected(getRows().first());
    } else if (selectedLayerId && !getRowById(selectedLayerId).length) {
      setRowSelected(getRows().first());
    } else if (selectedLayerId) {
      const $selectedRow = getRowById(selectedLayerId);
      if ($selectedRow.length) {
        setRowSelected($selectedRow);
      }
    }

    renderLayerList();
    renderTimeline();
    refreshInspector();
    renderStageRulers();
    syncQuickToolAvailability();
    syncGuidesQuickToolLabel();
  }

  function initRows() {
    if (forcePluginFullViewOnLoad) {
      setPluginViewerFullscreen(true, { skipRender: true, forceRender: false });
    } else {
      resetToWindowedStart({ skipRender: true });
    }

    getRows().each(function () {
      const $row = $(this);
      getLayerId($row);
      updateRowState($row);
    });

    renumberRows();
    syncDesktopPresetFromInputs();
    updateDeviceControls();
    updateZoomControlsUi();
    normalizeSceneColorControls(
      $sceneColorMode.val(),
      {
        hex: $sceneColorHex.val(),
        rgb: parseChannelList($sceneColorRgbHidden.val(), 3, 255, [11, 16, 34]),
        cmyk: parseChannelList($sceneColorCmykHidden.val(), 4, 100, [68, 53, 0, 87]),
      }
    );
    renderPreview();
    ensureSlidesStateInitialized();
    syncActiveSlideSnapshot();
    renderSlidesMenu();
    setSlideStatus('', '');
    updateAnimationBuilderUi();
    bootstrapProjectsStore();
    renderProjectList();
  }

  $(document).on('click', '.cavinx-auth-add-layer', function (event) {
    event.preventDefault();
    const layerType = normalizeLayerType($(this).attr('data-layer-type'), DEFAULT_LAYER_TYPE);
    addRow(layerType);
  });

  $('#cavinx-auth-duplicate-layer').on('click', duplicateSelectedRow);
  $('#cavinx-auth-delete-layer').on('click', deleteSelectedRow);
  $('#cavinx-auth-layer-up').on('click', function () {
    moveSelected('up');
  });
  $('#cavinx-auth-layer-down').on('click', function () {
    moveSelected('down');
  });

  $('#cavinx-auth-inspector-image-select').on('click', function () {
    let $row = getSelectedRow();
    if (!$row.length) {
      $row = getRows().first();
      if ($row.length) {
        setRowSelected($row);
      }
    }

    if (!$row.length) {
      setProjectStatus('No layer selected. Add a layer first.', 'error');
      return;
    }

    if ($row.find('.cavinx-auth-layer-locked').is(':checked')) {
      setProjectStatus('Layer is locked. Unlock it to change media.', 'error');
      return;
    }

    const mediaFrame = createWpMediaFrame({
      title: 'Select image or SVG',
      button: { text: 'Use this file' },
      multiple: false,
      library: { type: ['image', 'image/webp', 'image/avif', 'image/svg+xml'] },
    });
    if (!mediaFrame) {
      return;
    }

    mediaFrame.on('select', function () {
      const attachment = mediaFrame.state().get('selection').first().toJSON();
      inspectorMap.image.val(compactImageValue(attachment.url || ''));
      syncInspectorToRow();
    });

    mediaFrame.open();
  });

  $('#cavinx-auth-scene-bg-select').on('click', function () {
    const $bgField = $('#cavinx-auth-scene-bg');
    if (!$bgField.length) {
      return;
    }

    const mediaFrame = createWpMediaFrame({
      title: 'Select scene background',
      button: { text: 'Use this file' },
      multiple: false,
      library: { type: ['image', 'image/webp', 'image/avif', 'image/svg+xml'] },
    });
    if (!mediaFrame) {
      return;
    }

    mediaFrame.on('select', function () {
      const attachment = mediaFrame.state().get('selection').first().toJSON();
      $bgField.val(compactImageValue(attachment.url || ''));
      renderPreview();
    });

    mediaFrame.open();
  });

  $('#cavinx-auth-scene-bg-select-icon').on('click', function (event) {
    event.preventDefault();
    $('#cavinx-auth-scene-bg-select').trigger('click');
  });

  $sceneColorMode.on('change', function () {
    const mode = sanitizeSceneColorMode($sceneColorMode.val());
    if (mode === 'rgb') {
      normalizeSceneColorControls(mode, { rgb: readSceneRgbInputs() });
    } else if (mode === 'cmyk') {
      normalizeSceneColorControls(mode, { cmyk: readSceneCmykInputs() });
    } else {
      normalizeSceneColorControls(mode, { hex: $sceneColorHex.val() });
    }
    renderPreview();
  });

  $sceneColorPicker.on('input change', function () {
    normalizeSceneColorControls('hex', { hex: $sceneColorPicker.val() });
    renderPreview();
  });

  $sceneColorHex.on('input change blur', function () {
    normalizeSceneColorControls('hex', { hex: $sceneColorHex.val() });
    renderPreview();
  });

  $sceneColorR.add($sceneColorG).add($sceneColorB).on('input change blur', function () {
    normalizeSceneColorControls('rgb', { rgb: readSceneRgbInputs() });
    renderPreview();
  });

  $sceneColorC.add($sceneColorM).add($sceneColorY).add($sceneColorK).on('input change blur', function () {
    normalizeSceneColorControls('cmyk', { cmyk: readSceneCmykInputs() });
    renderPreview();
  });

  Object.keys(inspectorMap).forEach(function (key) {
    const $input = inspectorMap[key];
    if (!$input.length) {
      return;
    }

    $input.on('input change', function () {
      syncInspectorToRow();
    });
  });

  $animBuilder.on('click', '.cavinx-auth-anim-btn', function (event) {
    event.preventDefault();
    const $selected = getSelectedRow();
    if (!$selected.length || $selected.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    const $btn = $(this);
    const target = ($btn.attr('data-anim-target') || '').toString();
    const value = ($btn.attr('data-anim-value') || '').toString();
    if (!target || !value) {
      return;
    }

    if (target === 'effect') {
      inspectorMap.anim_effect.val(normalizeAnimationChoice('effect', value));
    } else if (target === 'direction') {
      inspectorMap.anim_direction.val(normalizeAnimationChoice('direction', value));
    } else if (target === 'speed') {
      inspectorMap.anim_speed.val(normalizeAnimationChoice('speed', value));
    } else {
      return;
    }

    updateAnimationBuilderUi();
    syncInspectorToRow();
  });

  $stageWidth.add($stageHeight).on('input change', function () {
    if (currentDevice === 'desktop') {
      syncDesktopPresetFromInputs();
      refreshPresetControl();
    }
    updateStageSize();
    renderPreview();
  });

  $sizePreset.on('change', function () {
    const presetId = ($(this).val() || '').toString();
    const preset = getPresetById(currentDevice, presetId);
    if (!preset) {
      return;
    }

    currentPresetByDevice[currentDevice] = preset.id;

    if (currentDevice === 'desktop') {
      if (!preset.custom) {
        $stageWidth.val(preset.w);
        $stageHeight.val(preset.h);
      }
      syncDesktopPresetFromInputs();
      refreshPresetControl();
    }

    updateStageSize();
    renderPreview();
  });

  $deviceButtons.on('click', function () {
    const nextDevice = ($(this).data('device') || '').toString();
    if (!nextDevice || nextDevice === currentDevice) {
      return;
    }

    currentDevice = nextDevice;
    if (currentDevice === 'desktop') {
      currentOrientation = 'portrait';
    }

    updateDeviceControls();
    renderPreview();
  });

  $orientationButton.on('click', function () {
    if (currentDevice === 'desktop') {
      return;
    }

    currentOrientation = currentOrientation === 'portrait' ? 'landscape' : 'portrait';
    updateDeviceControls();
    renderPreview();
  });

  $fullscreenButton.on('click', function () {
    toggleFullscreenMode();
  });

  $browserFullscreenButton.on('click', function () {
    toggleBrowserFullscreenMode();
  });

  $zoomOutButton.on('click', function (event) {
    event.preventDefault();
    setStageZoomPercent(stageZoomPercent - STAGE_ZOOM_STEP_PERCENT);
  });

  $zoomInButton.on('click', function (event) {
    event.preventDefault();
    setStageZoomPercent(stageZoomPercent + STAGE_ZOOM_STEP_PERCENT);
  });

  $zoomFitButton.on('click', function (event) {
    event.preventDefault();
    setStageZoomPercent(100);
  });

  $zoomRange.on('input change', function () {
    setStageZoomPercent($(this).val());
  });

  $zoomInput.on('input', function () {
    const raw = ($(this).val() || '').toString().trim();
    if (!raw.length) {
      return;
    }
    setStageZoomPercent(raw);
  });

  $zoomInput.on('change blur', function () {
    setStageZoomPercent($(this).val(), { forceRender: true });
  });

  $quickToolsToggle.on('click', function (event) {
    event.preventDefault();
    toggleQuickTools();
  });

  $layerTypesToggle.on('click', function (event) {
    event.preventDefault();
    toggleLayerTypesMenu();
  });

  $layerTypesMenu.on('click', '.cavinx-auth-layer-type-item', function (event) {
    event.preventDefault();
    const layerType = normalizeLayerType($(this).attr('data-layer-type'), DEFAULT_LAYER_TYPE);
    addRow(layerType);
    closeLayerTypesMenu();
  });

  $slidesToggle.on('click', function (event) {
    event.preventDefault();
    toggleSlidesMenu();
  });

  $slideAdd.on('click', function (event) {
    event.preventDefault();
    addSlideFromUi();
  });

  $slideExport.on('click', function (event) {
    event.preventDefault();
    exportSlideById(activeSlideId);
  });

  $slideImport.on('click', function (event) {
    event.preventDefault();
    if ($slideImportFile.length) {
      $slideImportFile.trigger('click');
    }
  });

  $slideImportFile.on('change', function () {
    const fileInput = this;
    const file = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
    if (!file) {
      return;
    }

    const lowerName = (file.name || '').toLowerCase();
    if (!/\.json$/i.test(lowerName)) {
      setSlideStatus('Import failed: JSON file required.', 'error');
      fileInput.value = '';
      return;
    }

    importSlideFromFile(file, fileInput);
  });

  $slideGrid.on('click', '.cavinx-auth-slide-row__name, .cavinx-auth-slide-row__action', function (event) {
    event.preventDefault();
    const $button = $(this);
    if ($button.prop('disabled')) {
      return;
    }
    if ($(event.target).closest('.cavinx-auth-slide-rename-input').length) {
      return;
    }
    const action = ($button.attr('data-slide-action') || '').toString();
    const slideId = ($button.attr('data-slide-id') || '').toString();
    if (!slideId) {
      return;
    }

    if (action === 'open') {
      const $row = $button.closest('.cavinx-auth-slide-row');
      if (inlineRenameSlideId && inlineRenameSlideId !== slideId) {
        finishInlineSlideRename(true);
      }
      if ($row.hasClass('is-active')) {
        event.stopPropagation();
        startInlineSlideRename(slideId);
        return;
      }
    } else if (inlineRenameSlideId) {
      finishInlineSlideRename(true);
    }

    runSlideRowAction(action, slideId);
  });

  $slideGrid.on('dblclick', '.cavinx-auth-slide-row__name', function (event) {
    event.preventDefault();
    event.stopPropagation();
    const slideId = ($(this).attr('data-slide-id') || '').toString();
    startInlineSlideRename(slideId);
  });

  $slideGrid.on('mousedown click', '.cavinx-auth-slide-rename-input', function (event) {
    event.stopPropagation();
  });

  $slideGrid.on('keydown', '.cavinx-auth-slide-rename-input', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      event.stopPropagation();
      finishInlineSlideRename(true);
      return;
    }

    if (event.key === 'Escape') {
      event.preventDefault();
      event.stopPropagation();
      finishInlineSlideRename(false);
    }
  });

  $slideGrid.on('blur', '.cavinx-auth-slide-rename-input', function () {
    if (inlineRenameSlideId) {
      finishInlineSlideRename(true);
    }
  });

  $projectsToggle.on('click', function (event) {
    event.preventDefault();
    toggleProjectsMenu();
  });

  $projectSearch.on('input', function () {
    renderProjectList(($(this).val() || '').toString());
  });

  $projectList.on('change', function () {
    const nextId = ($(this).val() || '').toString();
    activeProjectId = nextId;
    const project = getProjectById(nextId);
    if (project) {
      $projectName.val(normalizeProjectName(project.name || ''));
    }
    updateProjectActionState();
  });

  $projectList.on('dblclick', function () {
    loadSelectedProject();
  });

  $projectName.on('keydown', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      saveProjectToStorage();
    }
  });

  $projectSave.on('click', function (event) {
    event.preventDefault();
    saveProjectToStorage();
  });

  $projectLoad.on('click', function (event) {
    event.preventDefault();
    loadSelectedProject();
  });

  $projectDelete.on('click', function (event) {
    event.preventDefault();
    deleteSelectedProject();
  });

  $projectExport.on('click', function (event) {
    event.preventDefault();
    exportSelectedProject();
  });

  $projectImport.on('click', function (event) {
    event.preventDefault();
    if ($projectImportFile.length) {
      $projectImportFile.trigger('click');
    }
  });

  $projectImportFile.on('change', function () {
    const fileInput = this;
    const file = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
    if (!file) {
      return;
    }

    const lowerName = (file.name || '').toLowerCase();
    if (/\.zip$/i.test(lowerName)) {
      importProjectsFromZipFile(file, fileInput);
      return;
    }

    const reader = new FileReader();
    reader.onload = function (loadEvent) {
      try {
        const text = ((loadEvent && loadEvent.target && loadEvent.target.result) || '').toString();
        const payload = JSON.parse(text);
        importProjectsFromPayload(payload);
      } catch (error) {
        setProjectStatus('Import failed: invalid JSON.', 'error');
      }
      if (fileInput) {
        fileInput.value = '';
      }
    };
    reader.onerror = function () {
      setProjectStatus('Import failed: unable to read file.', 'error');
      if (fileInput) {
        fileInput.value = '';
      }
    };
    reader.readAsText(file);
  });

  $quickToolsMenu.on('click', '.cavinx-auth-quicktool', function (event) {
    event.preventDefault();
    const action = ($(this).attr('data-action') || '').toString();
    runQuickToolAction(action);
    closeQuickTools();
  });

  $renameSave.on('click', function (event) {
    event.preventDefault();
    submitRenameLayerModal();
  });

  $renameCancel.on('click', function (event) {
    event.preventDefault();
    closeRenameLayerModal();
  });

  $renameModal.on('mousedown', function (event) {
    if ($(event.target).hasClass('cavinx-auth-rename-modal__backdrop')) {
      closeRenameLayerModal();
    }
  });

  $contextMenuRoot.on('click', '.cavinx-auth-context-menu__item', function (event) {
    event.preventDefault();
    event.stopPropagation();

    const $item = $(this);
    if ($item.prop('disabled') || $item.attr('aria-disabled') === 'true') {
      return;
    }

    const action = ($item.attr('data-action') || '').toString();
    closeContextMenu();
    runContextMenuAction(action);
  });

  $renameInput.on('keydown', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      submitRenameLayerModal();
      return;
    }

    if (event.key === 'Escape') {
      event.preventDefault();
      closeRenameLayerModal();
    }
  });

  $(document).on('mousedown', function (event) {
    if (inlineRenameLayerId && !$(event.target).closest('#cavinx-auth-layer-list, #cavinx-auth-timeline, .cavinx-auth-layer-rename-input, .cavinx-auth-timeline-rename-input').length) {
      finishInlineLayerRename(true);
    }
    if (inlineRenameSlideId && !$(event.target).closest('#cavinx-auth-slide-grid, .cavinx-auth-slide-rename-input').length) {
      finishInlineSlideRename(true);
    }

    if (hasOpenContextMenu() && !$(event.target).closest('#cavinx-auth-context-menu').length) {
      closeContextMenu();
    }

    if (
      openTimelineAccentLayerId &&
      !$(event.target).closest('.cavinx-auth-timeline-accent-palette, .cavinx-auth-timeline-layer-toggle.is-accent').length
    ) {
      closeTimelineAccentPalette();
    }

    if (!$quickTools.length) {
      if (!$(event.target).closest('#cavinx-auth-slides').length) {
        closeSlidesMenu();
      }
      if (!$(event.target).closest('#cavinx-auth-projects').length) {
        closeProjectsMenu();
      }
      if (!$(event.target).closest('#cavinx-auth-layer-types').length) {
        closeLayerTypesMenu();
      }
      return;
    }

    if (!$(event.target).closest('#cavinx-auth-quicktools').length) {
      closeQuickTools();
    }

    if (!$(event.target).closest('#cavinx-auth-projects').length) {
      closeProjectsMenu();
    }

    if (!$(event.target).closest('#cavinx-auth-slides').length) {
      closeSlidesMenu();
    }

    if (!$(event.target).closest('#cavinx-auth-layer-types').length) {
      closeLayerTypesMenu();
    }
  });

  $(document).on('keydown', function (event) {
    const key = (event.key || '').toString();
    const keyLower = key.toLowerCase();
    const isTypingTarget = $(event.target).is('input, textarea, select, [contenteditable="true"]');

    if ((event.ctrlKey || event.metaKey) && !event.altKey && !event.shiftKey && !isTypingTarget) {
      if (keyLower === 'c') {
        const $selected = getSelectedRow();
        if ($selected.length) {
          copyLayerToClipboard($selected);
          event.preventDefault();
          return;
        }
      }

      if (keyLower === 'v') {
        if (layerClipboard) {
          addLayerAtPercent(50, 50, layerClipboard);
          event.preventDefault();
          return;
        }
      }
    }

    if (hasOpenContextMenu()) {
      const $activeMenu = getActiveContextMenu();
      const $items = getContextFocusableItems($activeMenu);
      const currentIndex = $items.index(document.activeElement);

      if (key === 'Escape') {
        event.preventDefault();
        closeContextMenu();
        return;
      }

      if (key === 'ArrowDown') {
        event.preventDefault();
        if ($items.length) {
          const nextIndex = currentIndex >= 0 ? (currentIndex + 1) % $items.length : 0;
          focusContextMenuItemByIndex($activeMenu, nextIndex);
        }
        return;
      }

      if (key === 'ArrowUp') {
        event.preventDefault();
        if ($items.length) {
          const prevIndex = currentIndex >= 0 ? (currentIndex - 1 + $items.length) % $items.length : $items.length - 1;
          focusContextMenuItemByIndex($activeMenu, prevIndex);
        }
        return;
      }

      if (key === 'Home') {
        event.preventDefault();
        focusContextMenuItemByIndex($activeMenu, 0);
        return;
      }

      if (key === 'End') {
        event.preventDefault();
        if ($items.length) {
          focusContextMenuItemByIndex($activeMenu, $items.length - 1);
        }
        return;
      }

      if (key === 'Enter' || key === ' ') {
        if ($items.length && $(document.activeElement).closest('.cavinx-auth-context-menu__item').length) {
          event.preventDefault();
          $(document.activeElement).trigger('click');
          return;
        }
      }
    }

    if (key === 'Escape' && openTimelineAccentLayerId) {
      closeTimelineAccentPalette();
      return;
    }

    if (event.key === 'Escape') {
      if (inlineRenameSlideId) {
        event.preventDefault();
        finishInlineSlideRename(false);
        return;
      }
      if (inlineRenameLayerId) {
        event.preventDefault();
        finishInlineLayerRename(false);
        return;
      }
      if (isRenameModalOpen()) {
        event.preventDefault();
        closeRenameLayerModal();
        return;
      }
      closeSlidesMenu();
      closeProjectsMenu();
      closeQuickTools();
      closeLayerTypesMenu();
    }
  });

  $('#cavinx-auth-scene-bg').on('input change', renderPreview);
  $sceneLayoutMode.on('change', renderPreview);
  $sceneLayoutOffsetTop.on('input change', renderPreview);
  $sceneLayoutOffsetRight.on('input change', renderPreview);
  $sceneLayoutOffsetBottom.on('input change', renderPreview);
  $sceneLayoutOffsetLeft.on('input change', renderPreview);
  $sceneLayoutZIndex.on('input change', renderPreview);

  $layerList.on('click', '.cavinx-auth-layer-list-item', function (event) {
    if ($(event.target).closest('.cavinx-auth-layer-rename-input').length) {
      return;
    }

    const layerId = ($(this).attr('data-layer-id') || '').toString();
    if (inlineRenameLayerId && inlineRenameLayerId !== layerId) {
      finishInlineLayerRename(true);
    }

    const $row = getRowById(layerId);
    if ($row.length) {
      setRowSelected($row);
      renderPreview();
    }
  });

  $layerList.on('dblclick', '.cavinx-auth-layer-list-name', function (event) {
    event.preventDefault();
    event.stopPropagation();
    const layerId = ($(this).closest('.cavinx-auth-layer-list-item').attr('data-layer-id') || '').toString();
    startInlineLayerRename(layerId, 'list');
  });

  $layerList.on('click', '.cavinx-auth-layer-list-name', function (event) {
    const layerId = ($(this).closest('.cavinx-auth-layer-list-item').attr('data-layer-id') || '').toString();
    if (!layerId || selectedLayerId !== layerId) {
      return;
    }

    event.preventDefault();
    event.stopPropagation();
    startInlineLayerRename(layerId, 'list');
  });

  $layerList.on('mousedown click', '.cavinx-auth-layer-rename-input', function (event) {
    event.stopPropagation();
  });

  $layerList.on('keydown', '.cavinx-auth-layer-rename-input', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      event.stopPropagation();
      finishInlineLayerRename(true);
      return;
    }

    if (event.key === 'Escape') {
      event.preventDefault();
      event.stopPropagation();
      finishInlineLayerRename(false);
    }
  });

  $layerList.on('blur', '.cavinx-auth-layer-rename-input', function () {
    if (inlineRenameLayerId) {
      finishInlineLayerRename(true);
    }
  });

  $timeline.on('click', '.cavinx-auth-timeline-label', function (event) {
    if ($(event.target).closest('.cavinx-auth-timeline-rename-input, .cavinx-auth-timeline-layer-toggle, .cavinx-auth-timeline-accent-picker, .cavinx-auth-timeline-accent-palette').length) {
      return;
    }

    const layerId = ($(this).attr('data-layer-id') || '').toString();
    const $row = getRowById(layerId);
    if ($row.length) {
      setRowSelected($row);
      renderPreview();
    }
  });

  $timeline.on('contextmenu', '.cavinx-auth-timeline-row', function (event) {
    if ($(event.target).closest('.cavinx-auth-timeline-rename-input, .cavinx-auth-timeline-accent-picker, .cavinx-auth-timeline-accent-palette').length) {
      return;
    }

    event.preventDefault();
    event.stopPropagation();

    const $rowLine = $(this);
    const layerId = (
      $rowLine.find('.cavinx-auth-timeline-label').attr('data-layer-id') ||
      $rowLine.find('.cavinx-auth-timeline-track').attr('data-layer-id') ||
      ''
    ).toString();

    const $row = getRowById(layerId);
    if ($row.length) {
      setRowSelected($row);
    }

    openContextMenu('layer', event, { layerId: layerId });
  });

  $timeline.on('keydown', '.cavinx-auth-timeline-label', function (event) {
    if (event.key !== 'Enter' && event.key !== ' ') {
      return;
    }

    if ($(event.target).closest('.cavinx-auth-timeline-layer-toggle, .cavinx-auth-timeline-rename-input, .cavinx-auth-timeline-accent-picker, .cavinx-auth-timeline-accent-palette').length) {
      return;
    }

    event.preventDefault();
    const layerId = ($(this).attr('data-layer-id') || '').toString();
    const $row = getRowById(layerId);
    if ($row.length) {
      setRowSelected($row);
      renderPreview();
    }
  });

  $timeline.on('dblclick', '.cavinx-auth-timeline-layer-name', function (event) {
    event.preventDefault();
    event.stopPropagation();
    const layerId = ($(this).closest('.cavinx-auth-timeline-label').attr('data-layer-id') || '').toString();
    startInlineLayerRename(layerId, 'timeline');
  });

  $timeline.on('click', '.cavinx-auth-timeline-layer-name', function (event) {
    const layerId = ($(this).closest('.cavinx-auth-timeline-label').attr('data-layer-id') || '').toString();
    if (!layerId || selectedLayerId !== layerId) {
      return;
    }

    event.preventDefault();
    event.stopPropagation();
    startInlineLayerRename(layerId, 'timeline');
  });

  $timeline.on('mousedown click', '.cavinx-auth-timeline-rename-input', function (event) {
    event.stopPropagation();
  });

  $timeline.on('keydown', '.cavinx-auth-timeline-rename-input', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      event.stopPropagation();
      finishInlineLayerRename(true);
      return;
    }

    if (event.key === 'Escape') {
      event.preventDefault();
      event.stopPropagation();
      finishInlineLayerRename(false);
    }
  });

  $timeline.on('blur', '.cavinx-auth-timeline-rename-input', function () {
    if (inlineRenameLayerId) {
      finishInlineLayerRename(true);
    }
  });

  $timeline.on('click', '.cavinx-auth-timeline-layer-toggle', function (event) {
    event.preventDefault();
    event.stopPropagation();

    const $toggle = $(this);
    const $label = $toggle.closest('.cavinx-auth-timeline-label');
    const layerId = ($label.attr('data-layer-id') || '').toString();
    const toggleType = ($toggle.attr('data-toggle') || '').toString();
    const $row = getRowById(layerId);

    if (!$row.length || !toggleType) {
      return;
    }

    if (toggleType !== 'lock' && $row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    if (toggleType === 'lock') {
      const $locked = getField($row, 'locked');
      $locked.prop('checked', !$locked.is(':checked'));
      if ($locked.is(':checked') && openTimelineAccentLayerId === layerId) {
        closeTimelineAccentPalette();
      }
    } else if (toggleType === 'view') {
      const $hidden = getField($row, 'hidden');
      $hidden.prop('checked', !$hidden.is(':checked'));
    } else if (toggleType === 'accent') {
      const accentState = getLayerAccentState($row);
      const nextEnabled = !accentState.enabled;
      setLayerAccentState($row, accentState.accent, nextEnabled);
      if (nextEnabled) {
        openTimelineAccentLayerId = layerId;
      } else if (openTimelineAccentLayerId === layerId) {
        openTimelineAccentLayerId = '';
      }
    }

    updateRowState($row);
    setRowSelected($row);
    renderPreview();
  });

  $timeline.on('dblclick', '.cavinx-auth-timeline-layer-toggle.is-accent', function (event) {
    event.preventDefault();
    event.stopPropagation();

    const layerId = (
      $(this).closest('.cavinx-auth-timeline-label').attr('data-layer-id') || ''
    ).toString();
    if (!layerId) {
      return;
    }
    openTimelineAccentLayerId = openTimelineAccentLayerId === layerId ? '' : layerId;
    renderTimeline();
  });

  $timeline.on('click mousedown keydown', '.cavinx-auth-timeline-accent-picker', function (event) {
    event.stopPropagation();
  });

  $timeline.on('input change', '.cavinx-auth-timeline-accent-picker', function (event) {
    event.stopPropagation();

    const $picker = $(this);
    const layerId = ($picker.attr('data-layer-id') || '').toString();
    const $row = getRowById(layerId);
    if (!$row.length) {
      return;
    }

    const nextColor = normalizeHexColor($picker.val(), TIMELINE_DEFAULT_ACCENT);
    setLayerAccentState($row, nextColor, true);
    updateRowState($row);
    setRowSelected($row);
    renderPreview();
  });

  $timeline.on('click', '.cavinx-auth-timeline-accent-swatch', function (event) {
    event.preventDefault();
    event.stopPropagation();

    const $swatch = $(this);
    const nextColor = normalizeHexColor($swatch.attr('data-color') || '', TIMELINE_DEFAULT_ACCENT);
    const layerId = (
      $swatch.closest('.cavinx-auth-timeline-accent-palette').attr('data-layer-id') || ''
    ).toString();
    const $row = getRowById(layerId);
    if (!$row.length || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    setLayerAccentState($row, nextColor, true);
    openTimelineAccentLayerId = '';
    updateRowState($row);
    setRowSelected($row);
    renderPreview();
  });

  $timeline.on('click', '.cavinx-auth-timeline-play', function () {
    if (timelinePlaying) {
      stopTimelinePlayback();
    } else {
      startTimelinePlayback();
    }
  });

  $timeline.on('scroll', '.cavinx-auth-timeline-scroll', function () {
    if (hasOpenContextMenu()) {
      closeContextMenu();
    }
    updateTimelineAccentPalettePlacement();
  });

  $timeline.on('click', '.cavinx-auth-timeline-reset', function () {
    stopTimelinePlayback();
    setTimelinePlayhead(0, { ensureVisible: true });
  });

  $timeline.on('click', '.cavinx-auth-timeline-ruler-main, .cavinx-auth-timeline-track', function (event) {
    if ($(event.target).closest('.cavinx-auth-timeline-bar').length) {
      return;
    }

    const $scope = $(this);
    const $targetTrack = $scope.hasClass('cavinx-auth-timeline-track')
      ? $scope
      : $scope.find('.cavinx-auth-timeline-ruler-track').first();

    if (!$targetTrack.length) {
      return;
    }

    const seconds = getSecondsFromTimelinePointer(event, $targetTrack);
    stopTimelinePlayback();
    setTimelinePlayhead(seconds, { ensureVisible: true });

    if ($scope.hasClass('cavinx-auth-timeline-track')) {
      const layerId = ($scope.attr('data-layer-id') || '').toString();
      const $row = getRowById(layerId);
      if ($row.length) {
        setRowSelected($row);
      }
    }
  });

  $timeline.on('mousedown pointerdown', '.cavinx-auth-timeline-handle, .cavinx-auth-timeline-bar', function (event) {
    if (!isPrimaryPointerEvent(event)) {
      return;
    }

    const $bar = $(event.target).closest('.cavinx-auth-timeline-bar');
    if (!$bar.length) {
      return;
    }

    const layerId = ($bar.attr('data-layer-id') || '').toString();
    const $row = getRowById(layerId);
    if (!$row.length || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    const $track = $bar.closest('.cavinx-auth-timeline-track');
    if (!$track.length) {
      return;
    }

    const mode = $(event.target).hasClass('cavinx-auth-timeline-handle')
      ? ($(event.target).attr('data-handle') || 'move').toString()
      : 'move';
    const start = parseFloat(($bar.attr('data-start-seconds') || '0').toString());
    const end = parseFloat(($bar.attr('data-end-seconds') || '0').toString());
    const safeStart = Number.isFinite(start) ? start : 0;
    const safeEnd = Number.isFinite(end) ? end : safeStart;
    const secondsAtPointer = getSecondsFromTimelinePointer(event, $track);

    timelineDragState = {
      mode: mode,
      layerId: layerId,
      $row: $row,
      $track: $track,
      initialStart: safeStart,
      initialEnd: safeEnd,
      pointerOffset: secondsAtPointer - safeStart,
    };

    stopTimelinePlayback();
    setRowSelected($row);
    event.preventDefault();
    event.stopPropagation();
  });

  $tbody.on('click', 'tr.cavinx-layer-row', function (event) {
    if ($(event.target).closest('button, input, a, label').length) {
      return;
    }
    setRowSelected($(this));
    renderPreview();
  });

  $tbody.on('change', '.cavinx-auth-layer-locked, .cavinx-auth-layer-hidden, .cavinx-layer-accent-enabled', function () {
    const $row = $(this).closest('tr.cavinx-layer-row');
    updateRowState($row);
    renderPreview();
  });

  $tbody.on('input change', 'input[type="text"], input[type="url"], input[type="number"]', function () {
    renderPreview();
  });

  $tbody.on('click', '.cavinx-auth-layer-up', function () {
    const $row = $(this).closest('tr.cavinx-layer-row');
    if ($row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    const $prev = $row.prev('tr.cavinx-layer-row');
    if ($prev.length) {
      $row.insertBefore($prev);
      renumberRows();
      renderPreview();
      setRowSelected($row);
    }
  });

  $tbody.on('click', '.cavinx-auth-layer-down', function () {
    const $row = $(this).closest('tr.cavinx-layer-row');
    if ($row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    const $next = $row.next('tr.cavinx-layer-row');
    if ($next.length) {
      $row.insertAfter($next);
      renumberRows();
      renderPreview();
      setRowSelected($row);
    }
  });

  $tbody.on('click', '.cavinx-auth-layer-delete', function () {
    const $row = $(this).closest('tr.cavinx-layer-row');
    if ($row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    const wasSelected = selectedLayerId === getLayerId($row);
    const $fallback = $row.prev('tr.cavinx-layer-row').length ? $row.prev('tr.cavinx-layer-row') : $row.next('tr.cavinx-layer-row');
    $row.remove();
    renumberRows();
    renderPreview();

    if (wasSelected) {
      setRowSelected($fallback.length ? $fallback : getRows().first());
    }
  });

  $tbody.on('click', '.cavinx-auth-layer-media', function () {
    const $button = $(this);
    const $row = $button.closest('tr.cavinx-layer-row');
    if ($row.find('.cavinx-auth-layer-locked').is(':checked')) {
      setProjectStatus('Layer is locked. Unlock it to change media.', 'error');
      return;
    }

    const mediaFrame = createWpMediaFrame({
      title: 'Select image or SVG',
      button: { text: 'Use this file' },
      multiple: false,
      library: { type: ['image', 'image/webp', 'image/avif', 'image/svg+xml'] },
    });
    if (!mediaFrame) {
      return;
    }

    mediaFrame.on('select', function () {
      const attachment = mediaFrame.state().get('selection').first().toJSON();
      getField($row, 'image').val(compactImageValue(attachment.url || ''));
      renderPreview();
    });

    mediaFrame.open();
  });

  $stage.on('mousedown', '.cavinx-auth-preview-layer', function (event) {
    const $layer = $(this);
    const layerId = ($layer.attr('data-layer-id') || '').toString();

    const $row = getRowById(layerId);
    if (!$row.length) {
      return;
    }

    setRowSelected($row);

    if ($row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    dragState = {
      $row: $row,
      $layer: $layer,
      stageRect: $stage[0].getBoundingClientRect(),
    };

    event.preventDefault();
  });

  $stage.on('contextmenu', function (event) {
    if ($(event.target).closest('.cavinx-auth-preview-layer').length) {
      return;
    }

    event.preventDefault();
    event.stopPropagation();

    const cursor = getStageCursorPercentFromPointer(event);
    openContextMenu('scene', event, { cursorX: cursor.x, cursorY: cursor.y });
  });

  $(document).on('mousemove pointermove', function (event) {
    if (!isPrimaryPointerStreamEvent(event)) {
      return;
    }

    if (timelineDragState) {
      const drag = timelineDragState;

      if (drag.layerId) {
        const $liveTrack = $timeline.find('.cavinx-auth-timeline-track[data-layer-id="' + drag.layerId + '"]').first();
        if ($liveTrack.length) {
          drag.$track = $liveTrack;
        }
      }

      const pointerSeconds = getSecondsFromTimelinePointer(event, drag.$track);
      const initialDuration = Math.max(0, drag.initialEnd - drag.initialStart);

      let nextStart = drag.initialStart;
      let nextEnd = drag.initialEnd;

      if (drag.mode === 'start') {
        const maxStart = Math.max(0, drag.initialEnd - TIMELINE_MIN_DURATION_SECONDS);
        nextStart = clamp(pointerSeconds, 0, maxStart);
      } else if (drag.mode === 'end') {
        const minEnd = drag.initialStart + TIMELINE_MIN_DURATION_SECONDS;
        nextEnd = clamp(pointerSeconds, minEnd, TIMELINE_MAX_SECONDS);
      } else {
        nextStart = clamp(pointerSeconds - drag.pointerOffset, 0, Math.max(0, TIMELINE_MAX_SECONDS - initialDuration));
        nextEnd = clamp(nextStart + initialDuration, nextStart, TIMELINE_MAX_SECONDS);
      }

      setLayerTiming(drag.$row, nextStart, nextEnd);
      setTimelinePlayhead(nextStart);
      renderTimeline();
      refreshInspector();
      event.preventDefault();
    }

    if (!dragState) {
      return;
    }

    const rect = dragState.stageRect;
    const x = snapStagePercent(((event.clientX - rect.left) / rect.width) * 100, 'x');
    const y = snapStagePercent(((event.clientY - rect.top) / rect.height) * 100, 'y');

    getField(dragState.$row, 'x').val(formatPercent(x));
    getField(dragState.$row, 'y').val(formatPercent(y));

    dragState.$layer.css({ left: x + '%', top: y + '%' });
    refreshInspector();
  });

  $(document).on('mouseup pointerup pointercancel', function () {
    if (timelineDragState) {
      timelineDragState = null;
      renderPreview();
    }

    if (!dragState) {
      return;
    }

    dragState = null;
    renderPreview();
  });

  $stage.on('wheel', '.cavinx-auth-preview-layer', function (event) {
    const $layer = $(this);
    const layerId = ($layer.attr('data-layer-id') || '').toString();
    const $row = getRowById(layerId);

    if (!$row.length || $row.find('.cavinx-auth-layer-locked').is(':checked')) {
      return;
    }

    const stageWidth = $stage.innerWidth() || 1;
    const currentWidth = parseCssDimensionToPercent(getField($row, 'w').val(), stageWidth, 36);
    const delta = event.originalEvent.deltaY < 0 ? 1.5 : -1.5;
    const nextWidth = clamp(currentWidth + delta, 5, 95);

    getField($row, 'w').val(formatPercent(nextWidth));
    renderPreview();
    event.preventDefault();
  });

  $stage.on('click', '.cavinx-auth-preview-layer', function () {
    const layerId = ($(this).attr('data-layer-id') || '').toString();
    const $row = getRowById(layerId);

    if ($row.length) {
      setRowSelected($row);
    }
  });

  $(window).on('resize', function () {
    closeContextMenu();
    updateAdminChromeOffsets();
    renderPreview();
  });

  $(document).on('click', '#collapse-menu', function () {
    triggerEditorResizeSync();
  });

  if (window.MutationObserver && document.body) {
    let previousBodyClass = document.body.className;
    const bodyClassObserver = new MutationObserver(function () {
      const nextBodyClass = document.body.className;
      if (nextBodyClass !== previousBodyClass) {
        previousBodyClass = nextBodyClass;
        triggerEditorResizeSync();
      }
    });
    bodyClassObserver.observe(document.body, {
      attributes: true,
      attributeFilter: ['class'],
    });

    const menuWrap = document.getElementById('adminmenuwrap');
    const menuBack = document.getElementById('adminmenuback');
    const menuObserverConfig = {
      attributes: true,
      attributeFilter: ['class', 'style'],
    };

    if (menuWrap) {
      const menuWrapObserver = new MutationObserver(function () {
        triggerEditorResizeSync();
      });
      menuWrapObserver.observe(menuWrap, menuObserverConfig);
    }

    if (menuBack) {
      const menuBackObserver = new MutationObserver(function () {
        triggerEditorResizeSync();
      });
      menuBackObserver.observe(menuBack, menuObserverConfig);
    }
  }

  $(window).on('pageshow', function () {
    updateAdminChromeOffsets();
    if (forcePluginFullViewOnLoad) {
      setPluginViewerFullscreen(true, { skipRender: true, forceRender: false });
    } else {
      resetToWindowedStart({ skipRender: true });
    }
    renderPreview();
    closeContextMenu();
    closeSlidesMenu();
    closeProjectsMenu();
    closeQuickTools();
    updateBrowserFullscreenButton();
  });

  $(document).on('fullscreenchange webkitfullscreenchange mozfullscreenchange MSFullscreenChange', function () {
    syncBrowserFullscreenLayoutState();
  });

  $tbody.closest('form').on('submit', function () {
    stopTimelinePlayback();
  });

  updateAdminChromeOffsets();
  updateBrowserFullscreenButton();
  initRows();
  handleInitialModuleAction();
})(jQuery);
