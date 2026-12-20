import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import {
  TextControl,
  SelectControl,
  RangeControl,
  PanelBody,
  ColorPalette,
  BaseControl,
} from '@wordpress/components';
import { InspectorControls } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';

function Edit({ attributes, setAttributes }) {
  const {
    slidesPerViewDesktop,
    slidesPerViewMobile,
    behavior,
    progressBarColor,
    marqueeGap,
    marqueeSpeed,
  } = attributes;
  const blockProps = useBlockProps({
    className: `swiper is-${behavior || 'normal'}`,
    style:
      behavior === 'marquee'
        ? { '--marquee-gap': `${marqueeGap}rem` }
        : undefined,
  });
  const ALLOWED_BLOCKS = ['urbanfox/slider-slide'];

  const themeColors = useSelect(select => {
    const settings = select('core/block-editor').getSettings();
    return settings.colors || [];
  }, []);

  return (
    <div {...blockProps}>
      <InnerBlocks allowedBlocks={ALLOWED_BLOCKS} />
      <InspectorControls>
        <PanelBody
          title={__('Slider settings', 'urbanfox-core')}
          initialOpen={true}
        >
          <SelectControl
            label={__('Behavior', 'urbanfox-core')}
            value={behavior}
            options={[
              {
                label: __('Normal slider', 'urbanfox-core'),
                value: 'normal',
              },
              {
                label: __('Continuous marquee', 'urbanfox-core'),
                value: 'marquee',
              },
              {
                label: __('Vertical', 'urbanfox-core'),
                value: 'vertical',
              },
              {
                label: __('Hero with Progress Bar', 'urbanfox-core'),
                value: 'hero-progress',
              },
            ]}
            onChange={value => setAttributes({ behavior: value })}
            __next40pxDefaultSize
            __nextHasNoMarginBottom
          />

          {behavior === 'hero-progress' && (
            <BaseControl
              label={__('Progress bar color', 'urbanfox-core')}
              __nextHasNoMarginBottom
            >
              <ColorPalette
                colors={themeColors}
                value={progressBarColor}
                onChange={value =>
                  setAttributes({ progressBarColor: value || '' })
                }
              />
            </BaseControl>
          )}

          {behavior === 'marquee' && (
            <>
              <RangeControl
                label={__('Spacing between slides (rem)', 'urbanfox-core')}
                value={marqueeGap}
                onChange={value => setAttributes({ marqueeGap: value ?? 3 })}
                min={0}
                max={8}
                step={0.25}
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
              <RangeControl
                label={__('Marquee speed', 'urbanfox-core')}
                help={__('Higher = slower scroll.', 'urbanfox-core')}
                value={marqueeSpeed}
                onChange={value =>
                  setAttributes({ marqueeSpeed: value || 6000 })
                }
                min={2000}
                max={20000}
                step={500}
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
            </>
          )}

          {behavior === 'normal' && (
            <>
              <TextControl
                label={__('Slides per view (Desktop)', 'urbanfox-core')}
                type="number"
                value={slidesPerViewDesktop}
                onChange={value =>
                  setAttributes({ slidesPerViewDesktop: Number(value) || 1 })
                }
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
              <TextControl
                label={__('Slides per view (Mobile)', 'urbanfox-core')}
                type="number"
                value={slidesPerViewMobile}
                onChange={value =>
                  setAttributes({ slidesPerViewMobile: Number(value) || 1 })
                }
                __next40pxDefaultSize
                __nextHasNoMarginBottom
              />
            </>
          )}
        </PanelBody>
      </InspectorControls>
    </div>
  );
}

export default Edit;
