<?php
declare(strict_types=1);
namespace Mindbuilding\Genf\DataProcessing;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;
use TYPO3\CMS\Frontend\DataProcessing\DatabaseQueryProcessor;
use TYPO3\CMS\Core\Utility\GeneralUtility;
final class ButtonsProcessor implements DataProcessorInterface
{
    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $processedData = GeneralUtility::makeInstance(DatabaseQueryProcessor::class)->process($cObj, $contentObjectConfiguration, $processorConfiguration, $processedData);
        $data = $processedData['data'] ?? [];
        $alignment = $data['tx_genf_button_alignment'] ?? 'start';
        $processedData['buttonAlignment'] = in_array($alignment, ['start','center','end'], true) ? $alignment : 'start';
        $processedData['buttonGap'] = self::number($data['tx_genf_button_gap'] ?? 12, 0, 100);
        foreach ($processedData['buttons'] ?? [] as $key => $record) {
            $b = $record['data'];
            $styles = [];
            foreach (['background'=>'#164e83','foreground'=>'#ffffff','hover_background'=>'#10395f','hover_foreground'=>'#ffffff','border_color'=>'#164e83'] as $field=>$default) {
                $value = (string)($b[$field] ?? '');
                $styles[] = '--genf-' . str_replace('_','-',$field) . ':' . (preg_match('/^#[0-9a-f]{6}$/iD',$value) ? $value : $default);
            }
            foreach (['border_width'=>[0,0,12],'padding_x'=>[24,0,100],'padding_y'=>[12,0,60],'radius'=>[6,0,100],'font_size'=>[16,10,48]] as $field=>[$default,$min,$max]) {
                $styles[] = '--genf-' . str_replace('_','-',$field) . ':' . self::number($b[$field] ?? $default,$min,$max) . 'px';
            }
            $weight = (string)($b['font_weight'] ?? '600');
            $styles[] = '--genf-font-weight:' . (in_array($weight,['400','500','600','700'],true) ? $weight : '600');
            $processedData['buttons'][$key]['style'] = implode(';',$styles);
            $processedData['buttons'][$key]['symbol'] = ['arrow'=>' →','download'=>' ↓','plus'=>' +'][$b['icon'] ?? 'none'] ?? '';
        }
        return $processedData;
    }
    private static function number(mixed $value, int $min, int $max): int
    {
        return max($min,min($max,(int)$value));
    }
}
