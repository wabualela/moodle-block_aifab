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

defined('MOODLE_INTERNAL') || die();

/**
 * Form for editing block_aifab instances
 *
 * @package    block_aifab
 * @copyright  2025 Wail Abualela <wailabualela@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_aifab_edit_form extends block_edit_form
{

    /**
     * Form fields specific to this type of block
     *
     * @param MoodleQuickForm $mform
     */
    protected function specific_definition($mform)
    {
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));

        $mform->addElement('text', 'config_labeltext', get_string('labeltext', 'block_aifab'));
        $mform->setType('config_labeltext', PARAM_TEXT);
        $mform->setDefault('config_labeltext', get_string('default_labeltext', 'block_aifab'));

        $mform->addElement('text', 'config_headertitle', get_string('headertitle', 'block_aifab'));
        $mform->setType('config_headertitle', PARAM_TEXT);
        $mform->setDefault('config_headertitle', get_string('default_headertitle', 'block_aifab'));

        $mform->addElement('text', 'config_welcomemessage', get_string('welcomemessage', 'block_aifab'));
        $mform->setType('config_welcomemessage', PARAM_TEXT);
        $mform->setDefault('config_welcomemessage', get_string('default_welcomemessage', 'block_aifab'));

        $mform->addElement('text', 'config_inputplaceholder', get_string('inputplaceholder', 'block_aifab'));
        $mform->setType('config_inputplaceholder', PARAM_TEXT);
        $mform->setDefault('config_inputplaceholder', get_string('default_inputplaceholder', 'block_aifab'));

    }
}
