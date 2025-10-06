/**
 * This configuration was generated using the CKEditor 5 Builder. You can modify it anytime using this link:
 * https://ckeditor.com/ckeditor-5/builder/?redirect=portal#installation/NodgNARATAdArDADBSBmEIAcmSoIwBsAnHCACy5GoEEhQFkoQCmAdiomMHmJ5z/wC6kAIZ4AZiIBGAE2SCgA
 */

const { ClassicEditor, AutoLink, Autosave, Bold, Essentials, Italic, Link, Paragraph } = window.CKEDITOR;

const LICENSE_KEY =
	'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE3NDU5NzExOTksImp0aSI6Ijk5MjExOWFiLTFiYzEtNDdmOS1hNGFlLWJjNTE5ZGYwZmUxYiIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiLCJzaCJdLCJ3aGl0ZUxhYmVsIjp0cnVlLCJsaWNlbnNlVHlwZSI6InRyaWFsIiwiZmVhdHVyZXMiOlsiKiJdLCJ2YyI6ImJmYjJkZjIwIn0.-yr8i_UOU9Ud23z4Nlaz6t3n5tGjPUuacsM_aTqKQTQATUiyyx3Xm1HGT58e52k4gcdM84RKxTSD-A58Bs8Gvw';

const editorConfig = {
	toolbar: {
		items: ['bold', 'italic', '|', 'link'],
		shouldNotGroupWhenFull: false
	},
	plugins: [AutoLink, Autosave, Bold, Essentials, Italic, Link, Paragraph],
	licenseKey: LICENSE_KEY,
	link: {
		addTargetToExternalLinks: true,
		defaultProtocol: 'https://',
		decorators: {
			toggleDownloadable: {
				mode: 'manual',
				label: 'Downloadable',
				attributes: {
					download: 'file'
				}
			}
		}
	},
	placeholder: 'Type or paste your content here!'
};

ClassicEditor.create(document.querySelector('#editor'), editorConfig);
