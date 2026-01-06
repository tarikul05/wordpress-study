/**
 * WordPress dependencies
 */
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl, Spinner } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useState, useEffect } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import { __ } from '@wordpress/i18n';

/**
 * Register Skills Display Block
 */
registerBlockType('trk/skills-display', {
    title: __('Skills Display', 'trk-skills-api'),
    description: __('Display skills from the Skills API', 'trk-skills-api'),
    category: 'widgets',
    icon: 'awards',
    keywords: [__('skills', 'trk-skills-api'), __('portfolio', 'trk-skills-api'), __('abilities', 'trk-skills-api')],
    
    attributes: {
        displayStyle: {
            type: 'string',
            default: 'grid'
        },
        showLevel: {
            type: 'boolean',
            default: true
        },
        showPercentage: {
            type: 'boolean',
            default: true
        },
        category: {
            type: 'string',
            default: 'all'
        }
    },

    edit: ({ attributes, setAttributes }) => {
        const { displayStyle, showLevel, showPercentage, category } = attributes;
        const [skills, setSkills] = useState([]);
        const [loading, setLoading] = useState(true);
        const blockProps = useBlockProps();

        // Fetch skills from REST API
        useEffect(() => {
            setLoading(true);
            apiFetch({ path: '/trk/v1/skills' })
                .then((data) => {
                    setSkills(data);
                    setLoading(false);
                })
                .catch((error) => {
                    console.error('Error fetching skills:', error);
                    setLoading(false);
                });
        }, []);

        // Filter skills by category
        const filteredSkills = category === 'all' 
            ? skills 
            : skills.filter(skill => skill.category === category);

        return (
            <div {...blockProps}>
                <InspectorControls>
                    <PanelBody title={__('Display Settings', 'trk-skills-api')}>
                        <SelectControl
                            label={__('Display Style', 'trk-skills-api')}
                            value={displayStyle}
                            options={[
                                { label: __('Grid', 'trk-skills-api'), value: 'grid' },
                                { label: __('List', 'trk-skills-api'), value: 'list' },
                                { label: __('Cards', 'trk-skills-api'), value: 'cards' }
                            ]}
                            onChange={(value) => setAttributes({ displayStyle: value })}
                        />
                        
                        <SelectControl
                            label={__('Filter by Category', 'trk-skills-api')}
                            value={category}
                            options={[
                                { label: __('All Categories', 'trk-skills-api'), value: 'all' },
                                { label: __('Frontend', 'trk-skills-api'), value: 'frontend' },
                                { label: __('Backend', 'trk-skills-api'), value: 'backend' },
                                { label: __('Design', 'trk-skills-api'), value: 'design' },
                                { label: __('General', 'trk-skills-api'), value: 'general' }
                            ]}
                            onChange={(value) => setAttributes({ category: value })}
                        />
                        
                        <ToggleControl
                            label={__('Show Skill Level', 'trk-skills-api')}
                            checked={showLevel}
                            onChange={(value) => setAttributes({ showLevel: value })}
                        />
                        
                        <ToggleControl
                            label={__('Show Percentage Bar', 'trk-skills-api')}
                            checked={showPercentage}
                            onChange={(value) => setAttributes({ showPercentage: value })}
                        />
                    </PanelBody>
                </InspectorControls>

                <div className="trk-skills-block-editor">
                    <h3>{__('Skills Display', 'trk-skills-api')}</h3>
                    
                    {loading ? (
                        <div className="trk-skills-loading">
                            <Spinner />
                            <p>{__('Loading skills...', 'trk-skills-api')}</p>
                        </div>
                    ) : filteredSkills.length === 0 ? (
                        <p className="trk-skills-empty">
                            {__('No skills found. Add some skills to display them here.', 'trk-skills-api')}
                        </p>
                    ) : (
                        <div className={`trk-skills-container trk-skills-${displayStyle}`}>
                            {filteredSkills.map((skill) => (
                                <div key={skill.id} className="trk-skill-item">
                                    {skill.thumbnail && (
                                        <div className="trk-skill-thumbnail">
                                            <img src={skill.thumbnail} alt={skill.title} />
                                        </div>
                                    )}
                                    <h4 className="trk-skill-title">{skill.title}</h4>
                                    {skill.content && (
                                        <div 
                                            className="trk-skill-content"
                                            dangerouslySetInnerHTML={{ __html: skill.content }}
                                        />
                                    )}
                                    {showLevel && (
                                        <div className="trk-skill-level">
                                            <span className="trk-skill-level-label">{__('Level:', 'trk-skills-api')} </span>
                                            <span className="trk-skill-level-value">{skill.level}</span>
                                        </div>
                                    )}
                                    {showPercentage && skill.percentage > 0 && (
                                        <>
                                            <div className="trk-skill-progress">
                                                <div 
                                                    className="trk-skill-progress-bar" 
                                                    style={{ width: `${skill.percentage}%` }}
                                                />
                                            </div>
                                            <div className="trk-skill-percentage">{skill.percentage}%</div>
                                        </>
                                    )}
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        );
    },

    save: () => {
        // Dynamic block - rendered via PHP
        return null;
    }
});
