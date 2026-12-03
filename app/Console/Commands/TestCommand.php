<?php

namespace App\Console\Commands;


use App\Models\Azbet;
use App\Models\Azresult;
use App\Services\ApiService;
use App\Services\HttpService;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Geometry\Factories\RectangleFactory;
use Intervention\Image\ImageManager;
use Intervention\Image\Typography\FontFactory;
use Godruoyi\LaravelOCR\OCR;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tgtest';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
//        \Godruoyi\OCR\Clients\BaiduClient:
        //$filePath = '/9j/4AAQSkZJRgABAgAAAQABAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCAAeAFADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD1jjB+U/f9PelXHzfKep7dKbg7cZ/ix196qahex6bYyXMrr8mdqlsb27AfX/6/aqew47Fm5v7K1kaO4uIYnJ3YkdVJG73+n6VchdZEV0YMjcqynIIz1FeV6rBcvHDql0w8y/Z3Cc/KARjr2549gK7XTTrkmmQi0+wwQx20Qg89GkMzbASTtYbFyQOhPBPpUSjoRKVlsbfHkyfKR16j61XPVuP4/wClVdC1I6xoKah5XlecG/d7923DMvXA9KwdS1O5vtXlsLW6W1toj+9nLbcYIBOTjoeAB19cHio/GzShH2s7xem52SY2N8p69MfWqtxqunaZ5X2++trTzPufaJVj3YxnGSM4yPzFZuiWdzFJJINaF/bFSrZbO1+2Dk9ic8jt17W59C07U7yO41G2hvPLTZFHOiukeTliAR1OFGTnG3jGTlT2ZTjBVEpPTyEtte0a+vIYLTVbGeZwdscVwjMcDPAB9AfyrQ43fcJ4HQDiub0TRtMbVF1i002zt4grRWnlQKpIBIaXKgZD8bevygEEb2FdCykkAMBhR360k+4q0YKaUfxGYG08L9729a5bxGLt9XtQtnPdWcQEhijT5WfJ6nB9Bx6E9M11O75ScD72f1oVuvyjkmrb0JjscD4m1K41Frc3Gmy2RQvjzM/NnHqo6Y/Wug0C6j1/TH0ueGWD7HHEpKyHL7lOCVxgqRztYMpzyDWhrOjW2sMv2hpU8ktt8sgZyR1yD6VaXQ9MeKCO4sbe5MMaxI88Su20dBkj/OamUlykTTcdDO8MXUtzpV4HKPDBcyQW8qIqiSJeFPygKR1GQAOK502dmPFt3DqUiCIuzjLlVJb5gCe3B/MV3MSpHatHHGkaIuFVBgAY4AHpVC902zv2/wBJt0kIfhujYx0yOcc9KpO82a4WTpPlb6HOaMsMHjJ4tPbfaEOpP3ht25646bsDP8889Jqlpc6jFFp8IjW1uGxeyMAcwfxRjBBDPnGew3HIO3NjT9PtNNt5FtIFjDkFuSSeD3PNXIDkjgdqmbumXVq3qKS6f1cb/wAtI+nTt+FNIGRkJ0HXFOzmSM+3+FMZ8EHapyB1ouzB7o//2Q==';
        $filePath = public_path('images/captcha.png');
        $response = OCR::baidu()->generalBasic($filePath);
        pp($response->toArray());

        exit;
//
//        $savePath = public_path("images/result/bet_1.png");
//
//        $jndResult = Azresult::query()->whereNotNull('result')->orderBy('id','desc')->limit(20)->get();
//        $resultData = [];
//        foreach ($jndResult as $value){
//            $resultArr = json_decode($value->result,true);
//            $first = (int)$resultArr['numbers'][0];
//            $fifth = (int)$resultArr['numbers'][4];
//            $qiannums = array_slice($resultArr['numbers'], 0, 3);
//            $zhongnums = array_slice($resultArr['numbers'], 1, 3);
//            $hounums = array_slice($resultArr['numbers'], 2, 3);
//
//            $resultData[] = [
//                'period' => $value->period,
//                'numbers' => $resultArr['numbers'],
//                'special' => $resultArr['sum']??0,
//                'size' => $resultArr['sum']> 22 ? '大' :'小',
//                'parity' => $resultArr['sum']% 2 === 1  ? '单' :'双',
//                'dragon_tiger' => $first > $fifth ? '龙' : ($first === $fifth ? '和' : '虎'),
//                'front_three' => $this->getSpecial($qiannums),
//                'middle_three' => $this->getSpecial($zhongnums),
//                'back_three' => $this->getSpecial($hounums),
//            ];
//        }
//        pp($resultData);

// 生成图片
//        $this->genLotteryResultImg($data, storage_path('app/lottery_result.png'));
//        $this->genLotteryResultImg($resultData, $savePath);
    }

    public function genLotteryResultImg($data, $savePath)
    {
        $manager = new ImageManager(new Driver());
        $rowHeight = 50; // 行高
        $headerHeight = $rowHeight + 30; // 表头高度
        $bgHeight = $headerHeight + count($data) * $rowHeight;

        // 定义列宽：结果列更宽，其他列较窄
        $colWidths = [
            '期数' => 100,   // 期数需要显示完整期号
            '结果' => 180,   // 结果列最宽（用于显示5个数字球）
            '特码' => 50,    // 特码（数字）
            '大小' => 50, // 大/小
            '单双' => 50,    // 单/双
            '龙虎' => 50,    // 龙/虎
            '前三' => 50,    // 豹子/顺子等
            '中三' => 50,    // 豹子/顺子等
            '后三' => 50,    // 豹子/顺子等
        ];

        // 计算总宽度
        $totalWidth = array_sum($colWidths);
        $image = $manager->create($totalWidth, $bgHeight)->fill('#f0f5ff'); // 浅蓝色背景

        $headers = array_keys($colWidths);
        $headerY = 25; // 表头的 Y 坐标
        $fontSize = 16;

        //$fontPath = public_path('fonts/msyh.ttf');
        $boldFontPath = public_path('fonts/msyhbd.ttf');

        // 绘制标题
//        $image->text('彩票开奖结果', $totalWidth / 2, 20, function(FontFactory $font) use ($fontSize, $boldFontPath) {
//            $font->file($boldFontPath);
//            $font->size(24);
//            $font->color('#283c64'); // 深蓝色
//            $font->align('center');
//        });

        // 绘制表头
        $currentX = 0; // 当前X坐标
        foreach ($headers as $header) {
            $width = $colWidths[$header];
            $image->drawRectangle($currentX, $headerY - $rowHeight/2, function (RectangleFactory $rectangle) use($width, $rowHeight){
                $rectangle->size($width, $rowHeight);
                $rectangle->background('#283c64'); // 深蓝色背景
                $rectangle->border('#000000', 1);
            });

            $image->text($header, $currentX + $width/2, $headerY, function(FontFactory $font) use ($fontSize, $boldFontPath) {
                $font->file($boldFontPath);
                $font->size($fontSize);
                $font->color('#ffffff'); // 白色文字
                $font->align('center');
                $font->valign('middle');
            });

            $currentX += $width; // 移动到下一列
        }

        // 数字球颜色 (0-9)
        $ballColors = [
            '#dc3232', '#3278dc', '#32b450', '#a032dc', '#dc9632', // 红、蓝、绿、紫、橙
            '#dc3282', '#32c8c8', '#c8c832', '#9664c8', '#46b496'  // 粉、青、黄、紫罗兰、蓝绿
        ];

        // 绘制表格内容
        foreach ($data as $rowIndex => $row) {
            $y = $headerY + ($rowIndex + 1) * $rowHeight; // 计算行的 Y 坐标
            $currentX = 0; // 重置X坐标

            foreach ($headers as $header) {
                $width = $colWidths[$header];
                $cellValue = $this->getCellValue($header, $row);

                // 设置单元格背景色和文字颜色
                list($bgColor, $textColor) = $this->getCellStyle($header, $row);

                // 绘制单元格
                $image->drawRectangle($currentX, $y - $rowHeight/2, function (RectangleFactory $rectangle) use ($bgColor, $width, $rowHeight){
                    $rectangle->size($width, $rowHeight);
                    $rectangle->background($bgColor);
                    $rectangle->border('#000000', 1);
                });

                // 特殊处理"结果"列（绘制数字球）
                if ($header === '结果') {
                    $ballRadius = 14; // 半径
                    $ballSpacing = 35;
                    $startX = $currentX + 20; // 左边距
                    $centerY = $y;

                    foreach ($row['numbers'] as $number) {
                        $colorIndex = $number % count($ballColors);
                        $ballColor = $ballColors[$colorIndex];

                        // 绘制球
                        $image->drawCircle($startX, $centerY, function ($draw) use ($ballRadius, $ballColor) {
                            $draw->radius($ballRadius);
                            $draw->background($ballColor);
                            $draw->border( '#fff',1);
                        });

                        // 绘制球内数字
                        $image->text($number, $startX, $centerY, function(FontFactory $font) use ($boldFontPath) {
                            $font->file($boldFontPath);
                            $font->size(16);
                            $font->color('#ffffff');
                            $font->align('center');
                            $font->valign('middle');
                        });

                        $startX += $ballSpacing;
                    }
                }
                // 其他列绘制文本
                else {
                    $image->text($cellValue, $currentX + $width/2, $y, function(FontFactory $font) use ($fontSize, $boldFontPath, $textColor) {
                        $font->file($boldFontPath);
                        $font->size($fontSize);
                        $font->color($textColor);
                        $font->align('center');
                        $font->valign('middle');
                    });
                }

                $currentX += $width; // 移动到下一列
            }
        }

        // 绘制底部信息
        $image->text('生成时间: ' . date('Y-m-d H:i:s'), $totalWidth - 10, $bgHeight - 10, function(FontFactory $font) use ($boldFontPath) {
            $font->file($boldFontPath);
            $font->size(12);
            $font->color('#666666');
            $font->align('right');
        });

        // 保存图片
        $image->save($savePath);
    }

    private function getCellValue($header, $row)
    {
        switch ($header) {
            case '期数': return $row['period'];
            case '特码': return $row['special'];
            case '大小': return $row['size'];
            case '单双': return $row['parity'];
            case '龙虎': return $row['dragon_tiger'];
            case '前三': return $row['front_three'] ?? '无';
            case '中三': return $row['middle_three'] ?? '无';
            case '后三': return $row['back_three'] ?? '无';
            default: return '';
        }
    }

    private function getCellStyle($header, $row)
    {
        // 默认样式
        $bgColor = '#ffffff';
        $textColor = '#000000';

        switch ($header) {
            case '特码':
                $textColor = '#a032dc'; // 紫色
                break;

            case '大小':
                $textColor = $row['size'] === '大' ? '#dc3232' : '#3278dc'; // 大红/小蓝
                break;

            case '单双':
                $textColor = $row['parity'] === '单' ? '#dc3232' : '#3278dc'; // 单红/双蓝
                break;

            case '龙虎':
                if ($row['dragon_tiger'] === '龙') $textColor = '#dc3232'; // 红
                elseif ($row['dragon_tiger'] === '虎') $textColor = '#3278dc'; // 蓝
                else $textColor = '#32b450'; // 绿
                break;

            case '前三':
            case '中三':
            case '后三':
                $key = str_replace(['前', '中', '后'], ['front_', 'middle_', 'back_'], $header);
                $key = str_replace('三', 'three', $key);
                $value = $row[$key] ?? '无';

                if ($value === '无') {
                    $textColor = '#aaaaaa'; // 灰色
                } else {
                    $textColor = match($value) {
                        '豹子' => '#a032dc', // 紫色
                        '顺子' => '#32b450', // 绿色
                        '半顺' => '#dc9632', // 橙色
                        '对子' => '#3278dc', // 蓝色
                        '杂六' => '#dc3232', // 红色
                        default => '#000000'
                    };
                }
                break;
        }

        return [$bgColor, $textColor];
    }


    public function getSpecial(array $nums)
    {
        sort($nums);
        $a = (int)$nums[0];
        $b = (int)$nums[1];
        $c = (int)$nums[2];
        if(($a === $b && $b === $c)){
            return '豹子';
        }
        $straight1 = ($b - $a === 1 && $c - $b === 1);
        $straight2 = ($a === 0 && $b === 8 && $c === 9); // 089
        $straight3 = ($a === 0 && $b === 1 && $c === 9); // 019
        if(($straight1 || $straight2 || $straight3)){
            return '顺子';
        }
        if(($a === $b || $b === $c) && !($a === $b && $b === $c)){
            return '对子';
        }
        $diff1 = $b - $a === 1;
        $diff2 = $c - $b === 1;
        $diff3 = ($a === 0 && $c === 9); // 包含0和9的情况
        if(($diff1 || $diff2 || $diff3)){
            return '半顺';
        }
        return '杂六';
    }
}
