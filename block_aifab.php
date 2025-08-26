<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Block AI FAB
 *
 * Documentation: {@link https://moodledev.io/docs/apis/plugintypes/blocks}
 *
 * @package    block_aifab
 * @copyright  2025 Wail Abualela <wailabualela@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_aifab extends block_base
{

    /**
     * Block initialisation
     */
    public function init()
    {
        $this->title = get_string('pluginname', 'block_aifab');
    }

    public function has_config()
    {
        return false; // per-instance config only
    }

    public function applicable_formats()
    {
        return [ 
            'all' => true,
        ];
    }

    public function instance_allow_multiple()
    {
        return true;
    }

    /**
     * Get content
     *
     * @return stdClass
     */
    public function get_content()
    {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        // Defaults from lang strings.
        $data = [ 
            'labeltext'        => get_string('default_labeltext', 'block_aifab'),
            'headertitle'      => get_string('default_headertitle', 'block_aifab'),
            'welcomemessage'   => get_string('default_welcomemessage', 'block_aifab'),
            'inputplaceholder' => get_string('default_inputplaceholder', 'block_aifab'),
            // Whether the sheikh icon exists (we’ll still render; CSS sizes it).
            'hasicon'          => true,
        ];

        // Override from instance config.
        if (!empty($this->config)) {
            foreach ([ 'labeltext', 'headertitle', 'welcomemessage', 'inputplaceholder' ] as $k) {
                if (isset($this->config->$k) && $this->config->$k !== '') {
                    $data[ $k ] = $this->config->$k;
                }
            }
        }

        $this->content = (object) [ 
            'footer' => '',
            'text'   => $OUTPUT->render_from_template('block_aifab/ai_fab', $data),
        ];

        return $this->content;
    }
}
